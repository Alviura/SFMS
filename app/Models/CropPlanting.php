<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CropPlanting extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'field_id',
        'crop_id',
        'user_id',
        'planting_id',
        'status',
        'planting_date',
        'expected_harvest_date',
        'planted_area',
        'area_unit',
        'seed_quantity',
        'seed_unit',
        'seed_cost',
        'seed_source',
        'seed_variety',
        'planting_method',
        'plant_spacing',
        'row_spacing',
        'notes',
        'image_path',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'planting_date' => 'date',
        'expected_harvest_date' => 'date',
        'planted_area' => 'decimal:2',
        'seed_quantity' => 'decimal:2',
        'seed_cost' => 'decimal:2',
        'plant_spacing' => 'decimal:2',
        'row_spacing' => 'decimal:2',
    ];

    /**
     * Get the field that the crop is planted in.
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    /**
     * Get the crop that is planted.
     */
    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class);
    }

    /**
     * Get the user who recorded the planting.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the field activities for this crop planting.
     */
    public function fieldActivities(): HasMany
    {
        return $this->hasMany(FieldActivity::class);
    }

    /**
     * Get the field inputs for this crop planting.
     */
    public function fieldInputs(): HasMany
    {
        return $this->hasMany(FieldInput::class);
    }

    /**
     * Get the field harvests for this crop planting.
     */
    public function fieldHarvests(): HasMany
    {
        return $this->hasMany(FieldHarvest::class);
    }

    /**
     * Get the planted area in the specified unit.
     *
     * @param string $unit
     * @return float
     */
    public function getPlantedAreaInUnit(string $unit = null): float
    {
        $unit = $unit ?: $this->area_unit;
        
        if ($unit === $this->area_unit) {
            return (float) $this->planted_area;
        }
        
        // Convert between acres and hectares
        if ($this->area_unit === 'acre' && $unit === 'hectare') {
            return (float) $this->planted_area * 0.404686;
        } elseif ($this->area_unit === 'hectare' && $unit === 'acre') {
            return (float) $this->planted_area * 2.47105;
        }
        
        return (float) $this->planted_area;
    }

    /**
     * Get the planted area in acres.
     *
     * @return float
     */
    public function getPlantedAreaInAcresAttribute(): float
    {
        return $this->getPlantedAreaInUnit('acre');
    }

    /**
     * Get the planted area in hectares.
     *
     * @return float
     */
    public function getPlantedAreaInHectaresAttribute(): float
    {
        return $this->getPlantedAreaInUnit('hectare');
    }

    /**
     * Get the days since planting.
     *
     * @return int
     */
    public function getDaysSincePlantingAttribute(): int
    {
        return $this->planting_date->diffInDays(now());
    }

    /**
     * Get the days until expected harvest.
     *
     * @return int|null
     */
    public function getDaysUntilHarvestAttribute(): ?int
    {
        if (!$this->expected_harvest_date) {
            return null;
        }
        
        return now()->diffInDays($this->expected_harvest_date, false);
    }

    /**
     * Get the expected growing period in days.
     *
     * @return int|null
     */
    public function getExpectedGrowingPeriodAttribute(): ?int
    {
        if (!$this->expected_harvest_date) {
            return null;
        }
        
        return $this->planting_date->diffInDays($this->expected_harvest_date);
    }

    /**
     * Check if the planting is planned.
     *
     * @return bool
     */
    public function getIsPlannedAttribute(): bool
    {
        return $this->status === 'planned';
    }

    /**
     * Check if the planting is active.
     *
     * @return bool
     */
    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if the planting is harvested.
     *
     * @return bool
     */
    public function getIsHarvestedAttribute(): bool
    {
        return $this->status === 'harvested';
    }

    /**
     * Check if the planting failed.
     *
     * @return bool
     */
    public function getIsFailedAttribute(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * Check if the planting is abandoned.
     *
     * @return bool
     */
    public function getIsAbandonedAttribute(): bool
    {
        return $this->status === 'abandoned';
    }

    /**
     * Check if the planting is overdue for harvest.
     *
     * @return bool
     */
    public function getIsOverdueForHarvestAttribute(): bool
    {
        return $this->expected_harvest_date && 
               $this->expected_harvest_date->isPast() && 
               $this->status === 'active';
    }

    /**
     * Get the total cost of all inputs for this planting.
     *
     * @return float
     */
    public function getTotalInputCostAttribute(): float
    {
        return $this->fieldInputs()->sum('total_cost') + ($this->seed_cost ?: 0);
    }

    /**
     * Get the total cost of all activities for this planting.
     *
     * @return float
     */
    public function getTotalActivityCostAttribute(): float
    {
        return $this->fieldActivities()->sum('cost');
    }

    /**
     * Get the total cost of all operations for this planting.
     *
     * @return float
     */
    public function getTotalCostAttribute(): float
    {
        return $this->total_input_cost + $this->total_activity_cost;
    }

    /**
     * Get the total yield from all harvests for this planting.
     *
     * @return float
     */
    public function getTotalYieldAttribute(): float
    {
        return $this->fieldHarvests()->sum('quantity');
    }

    /**
     * Get the yield per acre/hectare.
     *
     * @return float
     */
    public function getYieldPerUnitAttribute(): float
    {
        if ($this->planted_area <= 0) {
            return 0;
        }
        
        return $this->total_yield / $this->planted_area;
    }

    /**
     * Get the cost per acre/hectare.
     *
     * @return float
     */
    public function getCostPerUnitAttribute(): float
    {
        if ($this->planted_area <= 0) {
            return 0;
        }
        
        return $this->total_cost / $this->planted_area;
    }

    /**
     * Get the cost per unit of yield.
     *
     * @return float|null
     */
    public function getCostPerYieldUnitAttribute(): ?float
    {
        if ($this->total_yield <= 0) {
            return null;
        }
        
        return $this->total_cost / $this->total_yield;
    }

    /**
     * Get the profit per unit of yield.
     *
     * @param float $pricePerUnit
     * @return float|null
     */
    public function getProfitPerYieldUnit(float $pricePerUnit): ?float
    {
        if ($this->total_yield <= 0) {
            return null;
        }
        
        $costPerUnit = $this->cost_per_yield_unit;
        
        if ($costPerUnit === null) {
            return null;
        }
        
        return $pricePerUnit - $costPerUnit;
    }

    /**
     * Get the total profit.
     *
     * @param float $pricePerUnit
     * @return float|null
     */
    public function getTotalProfit(float $pricePerUnit): ?float
    {
        $profitPerUnit = $this->getProfitPerYieldUnit($pricePerUnit);
        
        if ($profitPerUnit === null) {
            return null;
        }
        
        return $profitPerUnit * $this->total_yield;
    }

    /**
     * Scope a query to only include plantings with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include planned plantings.
     */
    public function scopePlanned($query)
    {
        return $query->where('status', 'planned');
    }

    /**
     * Scope a query to only include active plantings.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include harvested plantings.
     */
    public function scopeHarvested($query)
    {
        return $query->where('status', 'harvested');
    }

    /**
     * Scope a query to only include failed plantings.
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope a query to only include abandoned plantings.
     */
    public function scopeAbandoned($query)
    {
        return $query->where('status', 'abandoned');
    }

    /**
     * Scope a query to only include plantings for a specific field.
     */
    public function scopeForField($query, $fieldId)
    {
        return $query->where('field_id', $fieldId);
    }

    /**
     * Scope a query to only include plantings for a specific crop.
     */
    public function scopeForCrop($query, $cropId)
    {
        return $query->where('crop_id', $cropId);
    }

    /**
     * Scope a query to only include plantings recorded by a specific user.
     */
    public function scopeRecordedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include plantings from a specific date.
     */
    public function scopePlantedOn($query, $date)
    {
        return $query->where('planting_date', $date);
    }

    /**
     * Scope a query to only include plantings from a date range.
     */
    public function scopePlantedBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('planting_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include plantings with an expected harvest date from a specific date.
     */
    public function scopeExpectedHarvestOn($query, $date)
    {
        return $query->where('expected_harvest_date', $date);
    }

    /**
     * Scope a query to only include plantings with an expected harvest date from a date range.
     */
    public function scopeExpectedHarvestBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('expected_harvest_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include plantings that are overdue for harvest.
     */
    public function scopeOverdueForHarvest($query)
    {
        return $query->where('expected_harvest_date', '<', now())
            ->where('status', 'active');
    }

    /**
     * Scope a query to only include plantings with a specific seed variety.
     */
    public function scopeWithSeedVariety($query, $variety)
    {
        return $query->where('seed_variety', $variety);
    }

    /**
     * Scope a query to only include plantings with a specific planting method.
     */
    public function scopeWithPlantingMethod($query, $method)
    {
        return $query->where('planting_method', 'like', "%{$method}%");
    }
}
