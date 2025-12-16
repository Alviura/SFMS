<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldEquipmentUsage extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'equipment_id',
        'field_id',
        'crop_planting_id',
        'employee_id',
        'user_id',
        'usage_date',
        'start_time',
        'end_time',
        'hours_used',
        'area_covered',
        'area_unit',
        'activity_type',
        'description',
        'fuel_used',
        'fuel_unit',
        'fuel_cost',
        'operator_cost',
        'other_costs',
        'total_cost',
        'start_meter',
        'end_meter',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'usage_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'hours_used' => 'decimal:2',
        'area_covered' => 'decimal:2',
        'fuel_used' => 'decimal:2',
        'fuel_cost' => 'decimal:2',
        'operator_cost' => 'decimal:2',
        'other_costs' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'start_meter' => 'decimal:2',
        'end_meter' => 'decimal:2',
    ];

    /**
     * Get the equipment that was used.
     */
    public function equipment(): BelongsTo
    {
        return $this->belongsTo(FieldEquipment::class, 'equipment_id');
    }

    /**
     * Get the field where the equipment was used.
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    /**
     * Get the crop planting associated with the equipment usage.
     */
    public function cropPlanting(): BelongsTo
    {
        return $this->belongsTo(CropPlanting::class);
    }

    /**
     * Get the employee who operated the equipment.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who recorded the equipment usage.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the distance traveled (end meter - start meter).
     *
     * @return float|null
     */
    public function getDistanceTraveledAttribute(): ?float
    {
        if ($this->start_meter === null || $this->end_meter === null) {
            return null;
        }
        
        return max(0, $this->end_meter - $this->start_meter);
    }

    /**
     * Get the fuel efficiency (distance traveled / fuel used).
     *
     * @return float|null
     */
    public function getFuelEfficiencyAttribute(): ?float
    {
        if ($this->distance_traveled === null || $this->fuel_used === null || $this->fuel_used == 0) {
            return null;
        }
        
        return $this->distance_traveled / $this->fuel_used;
    }

    /**
     * Get the cost per hour.
     *
     * @return float|null
     */
    public function getCostPerHourAttribute(): ?float
    {
        if ($this->total_cost === null || $this->hours_used === null || $this->hours_used == 0) {
            return null;
        }
        
        return $this->total_cost / $this->hours_used;
    }

    /**
     * Get the cost per acre/hectare.
     *
     * @return float|null
     */
    public function getCostPerAreaAttribute(): ?float
    {
        if ($this->total_cost === null || $this->area_covered === null || $this->area_covered == 0) {
            return null;
        }
        
        return $this->total_cost / $this->area_covered;
    }

    /**
     * Get the fuel cost per hour.
     *
     * @return float|null
     */
    public function getFuelCostPerHourAttribute(): ?float
    {
        if ($this->fuel_cost === null || $this->hours_used === null || $this->hours_used == 0) {
            return null;
        }
        
        return $this->fuel_cost / $this->hours_used;
    }

    /**
     * Get the fuel used per hour.
     *
     * @return float|null
     */
    public function getFuelUsedPerHourAttribute(): ?float
    {
        if ($this->fuel_used === null || $this->hours_used === null || $this->hours_used == 0) {
            return null;
        }
        
        return $this->fuel_used / $this->hours_used;
    }

    /**
     * Get the area covered per hour.
     *
     * @return float|null
     */
    public function getAreaCoveredPerHourAttribute(): ?float
    {
        if ($this->area_covered === null || $this->hours_used === null || $this->hours_used == 0) {
            return null;
        }
        
        return $this->area_covered / $this->hours_used;
    }

    /**
     * Get the fuel used per acre/hectare.
     *
     * @return float|null
     */
    public function getFuelUsedPerAreaAttribute(): ?float
    {
        if ($this->fuel_used === null || $this->area_covered === null || $this->area_covered == 0) {
            return null;
        }
        
        return $this->fuel_used / $this->area_covered;
    }

    /**
     * Check if the area unit is acre.
     *
     * @return bool
     */
    public function getIsAcreAttribute(): bool
    {
        return $this->area_unit === 'acre';
    }

    /**
     * Check if the area unit is hectare.
     *
     * @return bool
     */
    public function getIsHectareAttribute(): bool
    {
        return $this->area_unit === 'hectare';
    }

    /**
     * Check if the fuel unit is liter.
     *
     * @return bool
     */
    public function getIsLiterAttribute(): bool
    {
        return $this->fuel_unit === 'liter';
    }

    /**
     * Check if the fuel unit is gallon.
     *
     * @return bool
     */
    public function getIsGallonAttribute(): bool
    {
        return $this->fuel_unit === 'gallon';
    }

    /**
     * Get the area covered in acres.
     *
     * @return float|null
     */
    public function getAreaCoveredInAcresAttribute(): ?float
    {
        if ($this->area_covered === null) {
            return null;
        }
        
        if ($this->is_acre) {
            return $this->area_covered;
        }
        
        // Convert hectares to acres
        return $this->area_covered * 2.47105;
    }

    /**
     * Get the area covered in hectares.
     *
     * @return float|null
     */
    public function getAreaCoveredInHectaresAttribute(): ?float
    {
        if ($this->area_covered === null) {
            return null;
        }
        
        if ($this->is_hectare) {
            return $this->area_covered;
        }
        
        // Convert acres to hectares
        return $this->area_covered * 0.404686;
    }

    /**
     * Get the fuel used in liters.
     *
     * @return float|null
     */
    public function getFuelUsedInLitersAttribute(): ?float
    {
        if ($this->fuel_used === null) {
            return null;
        }
        
        if ($this->is_liter) {
            return $this->fuel_used;
        }
        
        // Convert gallons to liters
        return $this->fuel_used * 3.78541;
    }

    /**
     * Get the fuel used in gallons.
     *
     * @return float|null
     */
    public function getFuelUsedInGallonsAttribute(): ?float
    {
        if ($this->fuel_used === null) {
            return null;
        }
        
        if ($this->is_gallon) {
            return $this->fuel_used;
        }
        
        // Convert liters to gallons
        return $this->fuel_used * 0.264172;
    }

    /**
     * Scope a query to only include equipment usage for a specific equipment.
     */
    public function scopeForEquipment($query, $equipmentId)
    {
        return $query->where('equipment_id', $equipmentId);
    }

    /**
     * Scope a query to only include equipment usage for a specific field.
     */
    public function scopeForField($query, $fieldId)
    {
        return $query->where('field_id', $fieldId);
    }

    /**
     * Scope a query to only include equipment usage for a specific crop planting.
     */
    public function scopeForCropPlanting($query, $cropPlantingId)
    {
        return $query->where('crop_planting_id', $cropPlantingId);
    }

    /**
     * Scope a query to only include equipment usage by a specific employee.
     */
    public function scopeByEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Scope a query to only include equipment usage recorded by a specific user.
     */
    public function scopeRecordedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include equipment usage on a specific date.
     */
    public function scopeOnDate($query, $date)
    {
        return $query->where('usage_date', $date);
    }

    /**
     * Scope a query to only include equipment usage within a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('usage_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include equipment usage with a specific activity type.
     */
    public function scopeWithActivityType($query, $activityType)
    {
        return $query->where('activity_type', 'like', "%{$activityType}%");
    }

    /**
     * Scope a query to only include equipment usage with hours used in a specific range.
     */
    public function scopeWithHoursUsedRange($query, $min, $max)
    {
        return $query->whereBetween('hours_used', [$min, $max]);
    }

    /**
     * Scope a query to only include equipment usage with area covered in a specific range.
     */
    public function scopeWithAreaCoveredRange($query, $min, $max)
    {
        return $query->whereBetween('area_covered', [$min, $max]);
    }

    /**
     * Scope a query to only include equipment usage with a specific area unit.
     */
    public function scopeWithAreaUnit($query, $areaUnit)
    {
        return $query->where('area_unit', $areaUnit);
    }

    /**
     * Scope a query to only include equipment usage with fuel used in a specific range.
     */
    public function scopeWithFuelUsedRange($query, $min, $max)
    {
        return $query->whereBetween('fuel_used', [$min, $max]);
    }

    /**
     * Scope a query to only include equipment usage with a specific fuel unit.
     */
    public function scopeWithFuelUnit($query, $fuelUnit)
    {
        return $query->where('fuel_unit', $fuelUnit);
    }

    /**
     * Scope a query to only include equipment usage with total cost in a specific range.
     */
    public function scopeWithTotalCostRange($query, $min, $max)
    {
        return $query->whereBetween('total_cost', [$min, $max]);
    }
}
