<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Field extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'field_id',
        'name',
        'size',
        'size_unit',
        'status',
        'location',
        'coordinates',
        'soil_type',
        'ph_level',
        'soil_analysis',
        'has_irrigation',
        'irrigation_type',
        'notes',
        'image_path',
        'user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'size' => 'decimal:2',
        'ph_level' => 'decimal:2',
        'has_irrigation' => 'boolean',
    ];

    /**
     * Get the user who created the field.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the crop plantings for this field.
     */
    public function cropPlantings(): HasMany
    {
        return $this->hasMany(CropPlanting::class);
    }

    /**
     * Get the field activities for this field.
     */
    public function fieldActivities(): HasMany
    {
        return $this->hasMany(FieldActivity::class);
    }

    /**
     * Get the field inputs for this field.
     */
    public function fieldInputs(): HasMany
    {
        return $this->hasMany(FieldInput::class);
    }

    /**
     * Get the field harvests for this field.
     */
    public function fieldHarvests(): HasMany
    {
        return $this->hasMany(FieldHarvest::class);
    }

    /**
     * Get the field soil tests for this field.
     */
    public function fieldSoilTests(): HasMany
    {
        return $this->hasMany(FieldSoilTest::class);
    }

    // Note: Removed unused relationships to non-existent models
    // (FieldIrrigationLog, FieldWeatherLog, FieldCost)

    /**
     * Get the current crop planting for this field.
     */
    public function getCurrentCropPlantingAttribute()
    {
        return $this->cropPlantings()
            ->where('status', 'active')
            ->orderBy('planting_date', 'desc')
            ->first();
    }

    /**
     * Get the size in the specified unit.
     *
     * @param string $unit
     * @return float
     */
    public function getSizeInUnit(string $unit = null): float
    {
        $unit = $unit ?: $this->size_unit;
        
        if ($unit === $this->size_unit) {
            return (float) $this->size;
        }
        
        // Convert between acres and hectares
        if ($this->size_unit === 'acre' && $unit === 'hectare') {
            return (float) $this->size * 0.404686;
        } elseif ($this->size_unit === 'hectare' && $unit === 'acre') {
            return (float) $this->size * 2.47105;
        }
        
        return (float) $this->size;
    }

    /**
     * Get the size in acres.
     *
     * @return float
     */
    public function getSizeInAcresAttribute(): float
    {
        return $this->getSizeInUnit('acre');
    }

    /**
     * Get the size in hectares.
     *
     * @return float
     */
    public function getSizeInHectaresAttribute(): float
    {
        return $this->getSizeInUnit('hectare');
    }

    /**
     * Check if the field is active.
     *
     * @return bool
     */
    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if the field is fallow.
     *
     * @return bool
     */
    public function getIsFallowAttribute(): bool
    {
        return $this->status === 'fallow';
    }

    /**
     * Check if the field is in preparation.
     *
     * @return bool
     */
    public function getIsInPreparationAttribute(): bool
    {
        return $this->status === 'preparation';
    }

    /**
     * Check if the field is planted.
     *
     * @return bool
     */
    public function getIsPlantedAttribute(): bool
    {
        return $this->status === 'planted';
    }

    /**
     * Check if the field is harvested.
     *
     * @return bool
     */
    public function getIsHarvestedAttribute(): bool
    {
        return $this->status === 'harvested';
    }

    /**
     * Check if the field is inactive.
     *
     * @return bool
     */
    public function getIsInactiveAttribute(): bool
    {
        return $this->status === 'inactive';
    }

    /**
     * Get the field name (alias for name).
     *
     * @return string
     */
    public function getFieldNameAttribute(): string
    {
        return $this->name ?? '';
    }

    /**
     * Get the field code (alias for field_id).
     *
     * @return string
     */
    public function getFieldCodeAttribute(): string
    {
        return $this->field_id ?? '';
    }

    /**
     * Get the area in hectares.
     *
     * @return float
     */
    public function getAreaHectaresAttribute(): float
    {
        if ($this->size_unit === 'hectare') {
            return (float) $this->size;
        } elseif ($this->size_unit === 'acre') {
            return (float) $this->size * 0.404686; // Convert acres to hectares
        }
        return (float) $this->size;
    }

    /**
     * Get GPS coordinates (alias for coordinates).
     *
     * @return string|null
     */
    public function getGpsCoordinatesAttribute(): ?string
    {
        return $this->coordinates;
    }

    /**
     * Get water source (alias for irrigation_type).
     *
     * @return string|null
     */
    public function getWaterSourceAttribute(): ?string
    {
        return $this->irrigation_type;
    }

    /**
     * Get creator relationship (alias for user).
     */
    public function creator()
    {
        return $this->user();
    }

    /**
     * Get updater relationship (alias for user).
     */
    public function updater()
    {
        return $this->user();
    }

    /**
     * Get the total cost of all inputs for this field.
     *
     * @return float
     */
    public function getTotalInputCostAttribute(): float
    {
        return $this->fieldInputs()->sum('total_cost');
    }

    /**
     * Get the total cost of all activities for this field.
     *
     * @return float
     */
    public function getTotalActivityCostAttribute(): float
    {
        return $this->fieldActivities()->sum('cost');
    }

    /**
     * Get the total cost of all operations for this field.
     *
     * @return float
     */
    public function getTotalCostAttribute(): float
    {
        return $this->total_input_cost + $this->total_activity_cost;
    }

    /**
     * Get the total yield from all harvests for this field.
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
        if ($this->size <= 0) {
            return 0;
        }
        
        return $this->total_yield / $this->size;
    }

    /**
     * Get the cost per acre/hectare.
     *
     * @return float
     */
    public function getCostPerUnitAttribute(): float
    {
        if ($this->size <= 0) {
            return 0;
        }
        
        return $this->total_cost / $this->size;
    }

    /**
     * Scope a query to only include active fields.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include fallow fields.
     */
    public function scopeFallow($query)
    {
        return $query->where('status', 'fallow');
    }

    /**
     * Scope a query to only include fields in preparation.
     */
    public function scopeInPreparation($query)
    {
        return $query->where('status', 'preparation');
    }

    /**
     * Scope a query to only include planted fields.
     */
    public function scopePlanted($query)
    {
        return $query->where('status', 'planted');
    }

    /**
     * Scope a query to only include harvested fields.
     */
    public function scopeHarvested($query)
    {
        return $query->where('status', 'harvested');
    }

    /**
     * Scope a query to only include inactive fields.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Scope a query to only include fields with a specific soil type.
     */
    public function scopeWithSoilType($query, $type)
    {
        return $query->where('soil_type', $type);
    }

    /**
     * Scope a query to only include fields with irrigation.
     */
    public function scopeWithIrrigation($query)
    {
        return $query->where('has_irrigation', true);
    }

    /**
     * Scope a query to only include fields without irrigation.
     */
    public function scopeWithoutIrrigation($query)
    {
        return $query->where('has_irrigation', false);
    }

    /**
     * Scope a query to only include fields with a specific irrigation type.
     */
    public function scopeWithIrrigationType($query, $type)
    {
        return $query->where('irrigation_type', $type);
    }

    /**
     * Scope a query to only include fields with a size greater than or equal to the specified value.
     */
    public function scopeWithMinSize($query, $size, $unit = null)
    {
        if ($unit && $unit !== $this->size_unit) {
            // Convert size to the field's unit
            if ($unit === 'acre' && $this->size_unit === 'hectare') {
                $size = $size * 0.404686;
            } elseif ($unit === 'hectare' && $this->size_unit === 'acre') {
                $size = $size * 2.47105;
            }
        }
        
        return $query->where('size', '>=', $size);
    }

    /**
     * Scope a query to only include fields with a size less than or equal to the specified value.
     */
    public function scopeWithMaxSize($query, $size, $unit = null)
    {
        if ($unit && $unit !== $this->size_unit) {
            // Convert size to the field's unit
            if ($unit === 'acre' && $this->size_unit === 'hectare') {
                $size = $size * 0.404686;
            } elseif ($unit === 'hectare' && $this->size_unit === 'acre') {
                $size = $size * 2.47105;
            }
        }
        
        return $query->where('size', '<=', $size);
    }

    /**
     * Scope a query to only include fields created by a specific user.
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
