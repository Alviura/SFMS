<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldHarvest extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'field_id',
        'crop_planting_id',
        'crop_id',
        'employee_id',
        'user_id',
        'harvest_date',
        'quantity',
        'unit',
        'area_harvested',
        'area_unit',
        'quality',
        'moisture_content',
        'price_per_unit',
        'total_value',
        'labor_cost',
        'equipment_cost',
        'transport_cost',
        'other_costs',
        'total_cost',
        'storage_location',
        'buyer',
        'status',
        'notes',
        'image_path',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'harvest_date' => 'date',
        'quantity' => 'decimal:2',
        'area_harvested' => 'decimal:2',
        'moisture_content' => 'decimal:2',
        'price_per_unit' => 'decimal:2',
        'total_value' => 'decimal:2',
        'labor_cost' => 'decimal:2',
        'equipment_cost' => 'decimal:2',
        'transport_cost' => 'decimal:2',
        'other_costs' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($harvest) {
            // Calculate total value if not provided
            if ($harvest->total_value === null && $harvest->price_per_unit !== null) {
                $harvest->total_value = $harvest->quantity * $harvest->price_per_unit;
            }
            
            // Calculate total cost if not provided
            if ($harvest->total_cost === null) {
                $harvest->total_cost = 
                    ($harvest->labor_cost ?: 0) + 
                    ($harvest->equipment_cost ?: 0) + 
                    ($harvest->transport_cost ?: 0) + 
                    ($harvest->other_costs ?: 0);
            }
        });

        static::updating(function ($harvest) {
            // Calculate total value if not provided
            if ($harvest->total_value === null && $harvest->price_per_unit !== null) {
                $harvest->total_value = $harvest->quantity * $harvest->price_per_unit;
            }
            
            // Calculate total cost if not provided
            if ($harvest->total_cost === null) {
                $harvest->total_cost = 
                    ($harvest->labor_cost ?: 0) + 
                    ($harvest->equipment_cost ?: 0) + 
                    ($harvest->transport_cost ?: 0) + 
                    ($harvest->other_costs ?: 0);
            }
        });
    }

    /**
     * Get the field that the harvest is for.
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    /**
     * Get the crop planting that the harvest is for.
     */
    public function cropPlanting(): BelongsTo
    {
        return $this->belongsTo(CropPlanting::class);
    }

    /**
     * Get the crop through the crop planting.
     */
    public function crop(): BelongsTo
    {
        return $this->belongsTo(Crop::class, 'crop_id', 'id');
    }

    /**
     * Get the employee who performed the harvest.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who recorded the harvest.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the area harvested in the specified unit.
     *
     * @param string $unit
     * @return float|null
     */
    public function getAreaHarvestedInUnit(string $unit = null): ?float
    {
        if ($this->area_harvested === null) {
            return null;
        }
        
        $unit = $unit ?: $this->area_unit;
        
        if ($unit === $this->area_unit) {
            return (float) $this->area_harvested;
        }
        
        // Convert between acres and hectares
        if ($this->area_unit === 'acre' && $unit === 'hectare') {
            return (float) $this->area_harvested * 0.404686;
        } elseif ($this->area_unit === 'hectare' && $unit === 'acre') {
            return (float) $this->area_harvested * 2.47105;
        }
        
        return (float) $this->area_harvested;
    }

    /**
     * Get the area harvested in acres.
     *
     * @return float|null
     */
    public function getAreaHarvestedInAcresAttribute(): ?float
    {
        return $this->getAreaHarvestedInUnit('acre');
    }

    /**
     * Get the area harvested in hectares.
     *
     * @return float|null
     */
    public function getAreaHarvestedInHectaresAttribute(): ?float
    {
        return $this->getAreaHarvestedInUnit('hectare');
    }

    /**
     * Get the yield per acre/hectare.
     *
     * @return float|null
     */
    public function getYieldPerUnitAreaAttribute(): ?float
    {
        if (!$this->area_harvested || $this->area_harvested <= 0) {
            return null;
        }
        
        return $this->quantity / $this->area_harvested;
    }

    /**
     * Get the profit.
     *
     * @return float|null
     */
    public function getProfitAttribute(): ?float
    {
        if ($this->total_value === null || $this->total_cost === null) {
            return null;
        }
        
        return $this->total_value - $this->total_cost;
    }

    /**
     * Get the profit margin.
     *
     * @return float|null
     */
    public function getProfitMarginAttribute(): ?float
    {
        if ($this->profit === null || $this->total_value <= 0) {
            return null;
        }
        
        return ($this->profit / $this->total_value) * 100;
    }

    /**
     * Get the profit per unit.
     *
     * @return float|null
     */
    public function getProfitPerUnitAttribute(): ?float
    {
        if ($this->profit === null || $this->quantity <= 0) {
            return null;
        }
        
        return $this->profit / $this->quantity;
    }

    /**
     * Get the cost per unit.
     *
     * @return float|null
     */
    public function getCostPerUnitAttribute(): ?float
    {
        if ($this->total_cost === null || $this->quantity <= 0) {
            return null;
        }
        
        return $this->total_cost / $this->quantity;
    }

    /**
     * Get the profit per acre/hectare.
     *
     * @return float|null
     */
    public function getProfitPerUnitAreaAttribute(): ?float
    {
        if ($this->profit === null || !$this->area_harvested || $this->area_harvested <= 0) {
            return null;
        }
        
        return $this->profit / $this->area_harvested;
    }

    /**
     * Get the cost per acre/hectare.
     *
     * @return float|null
     */
    public function getCostPerUnitAreaAttribute(): ?float
    {
        if ($this->total_cost === null || !$this->area_harvested || $this->area_harvested <= 0) {
            return null;
        }
        
        return $this->total_cost / $this->area_harvested;
    }

    /**
     * Get the value per acre/hectare.
     *
     * @return float|null
     */
    public function getValuePerUnitAreaAttribute(): ?float
    {
        if ($this->total_value === null || !$this->area_harvested || $this->area_harvested <= 0) {
            return null;
        }
        
        return $this->total_value / $this->area_harvested;
    }

    /**
     * Check if the harvest is stored.
     *
     * @return bool
     */
    public function getIsStoredAttribute(): bool
    {
        return $this->status === 'stored';
    }

    /**
     * Check if the harvest is sold.
     *
     * @return bool
     */
    public function getIsSoldAttribute(): bool
    {
        return $this->status === 'sold';
    }

    /**
     * Check if the harvest is processed.
     *
     * @return bool
     */
    public function getIsProcessedAttribute(): bool
    {
        return $this->status === 'processed';
    }

    /**
     * Check if the harvest is lost.
     *
     * @return bool
     */
    public function getIsLostAttribute(): bool
    {
        return $this->status === 'lost';
    }

    /**
     * Check if the harvest quality is excellent.
     *
     * @return bool
     */
    public function getIsExcellentQualityAttribute(): bool
    {
        return $this->quality === 'excellent';
    }

    /**
     * Check if the harvest quality is good.
     *
     * @return bool
     */
    public function getIsGoodQualityAttribute(): bool
    {
        return $this->quality === 'good';
    }

    /**
     * Check if the harvest quality is average.
     *
     * @return bool
     */
    public function getIsAverageQualityAttribute(): bool
    {
        return $this->quality === 'average';
    }

    /**
     * Check if the harvest quality is poor.
     *
     * @return bool
     */
    public function getIsPoorQualityAttribute(): bool
    {
        return $this->quality === 'poor';
    }

    /**
     * Check if the harvest quality is damaged.
     *
     * @return bool
     */
    public function getIsDamagedQualityAttribute(): bool
    {
        return $this->quality === 'damaged';
    }

    /**
     * Scope a query to only include harvests with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include stored harvests.
     */
    public function scopeStored($query)
    {
        return $query->where('status', 'stored');
    }

    /**
     * Scope a query to only include sold harvests.
     */
    public function scopeSold($query)
    {
        return $query->where('status', 'sold');
    }

    /**
     * Scope a query to only include processed harvests.
     */
    public function scopeProcessed($query)
    {
        return $query->where('status', 'processed');
    }

    /**
     * Scope a query to only include lost harvests.
     */
    public function scopeLost($query)
    {
        return $query->where('status', 'lost');
    }

    /**
     * Scope a query to only include harvests with a specific quality.
     */
    public function scopeWithQuality($query, $quality)
    {
        return $query->where('quality', $quality);
    }

    /**
     * Scope a query to only include excellent quality harvests.
     */
    public function scopeExcellentQuality($query)
    {
        return $query->where('quality', 'excellent');
    }

    /**
     * Scope a query to only include good quality harvests.
     */
    public function scopeGoodQuality($query)
    {
        return $query->where('quality', 'good');
    }

    /**
     * Scope a query to only include average quality harvests.
     */
    public function scopeAverageQuality($query)
    {
        return $query->where('quality', 'average');
    }

    /**
     * Scope a query to only include poor quality harvests.
     */
    public function scopePoorQuality($query)
    {
        return $query->where('quality', 'poor');
    }

    /**
     * Scope a query to only include damaged quality harvests.
     */
    public function scopeDamagedQuality($query)
    {
        return $query->where('quality', 'damaged');
    }

    /**
     * Scope a query to only include harvests for a specific field.
     */
    public function scopeForField($query, $fieldId)
    {
        return $query->where('field_id', $fieldId);
    }

    /**
     * Scope a query to only include harvests for a specific crop planting.
     */
    public function scopeForCropPlanting($query, $cropPlantingId)
    {
        return $query->where('crop_planting_id', $cropPlantingId);
    }

    /**
     * Scope a query to only include harvests performed by a specific employee.
     */
    public function scopePerformedBy($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Scope a query to only include harvests recorded by a specific user.
     */
    public function scopeRecordedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include harvests from a specific date.
     */
    public function scopeOnDate($query, $date)
    {
        return $query->where('harvest_date', $date);
    }

    /**
     * Scope a query to only include harvests from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('harvest_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include harvests with a specific buyer.
     */
    public function scopeForBuyer($query, $buyer)
    {
        return $query->where('buyer', 'like', "%{$buyer}%");
    }

    /**
     * Scope a query to only include harvests with a specific storage location.
     */
    public function scopeInStorageLocation($query, $location)
    {
        return $query->where('storage_location', 'like', "%{$location}%");
    }

    /**
     * Scope a query to only include harvests with a moisture content less than or equal to the specified value.
     */
    public function scopeWithMaxMoistureContent($query, $moisture)
    {
        return $query->where('moisture_content', '<=', $moisture);
    }

    /**
     * Scope a query to only include harvests with a moisture content greater than or equal to the specified value.
     */
    public function scopeWithMinMoistureContent($query, $moisture)
    {
        return $query->where('moisture_content', '>=', $moisture);
    }

    /**
     * Scope a query to only include profitable harvests.
     */
    public function scopeProfitable($query)
    {
        return $query->whereRaw('total_value > total_cost');
    }

    /**
     * Scope a query to only include unprofitable harvests.
     */
    public function scopeUnprofitable($query)
    {
        return $query->whereRaw('total_value <= total_cost');
    }
}
