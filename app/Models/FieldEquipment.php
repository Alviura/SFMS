<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldEquipment extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'model',
        'manufacturer',
        'serial_number',
        'type',
        'status',
        'purchase_date',
        'purchase_price',
        'warranty_expiry',
        'current_value',
        'expected_lifetime_years',
        'annual_depreciation_rate',
        'fuel_consumption_rate',
        'fuel_type',
        'horsepower',
        'capacity',
        'capacity_unit',
        'width',
        'maintenance_cost_ytd',
        'operating_cost_per_hour',
        'operating_cost_per_acre',
        'total_hours',
        'hours_ytd',
        'last_maintenance_date',
        'next_maintenance_date',
        'maintenance_notes',
        'storage_location',
        'operator',
        'notes',
        'image_path',
        'documents_path',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'purchase_date' => 'date',
        'warranty_expiry' => 'date',
        'purchase_price' => 'decimal:2',
        'current_value' => 'decimal:2',
        'annual_depreciation_rate' => 'decimal:2',
        'fuel_consumption_rate' => 'decimal:2',
        'horsepower' => 'decimal:2',
        'capacity' => 'decimal:2',
        'width' => 'decimal:2',
        'maintenance_cost_ytd' => 'decimal:2',
        'operating_cost_per_hour' => 'decimal:2',
        'operating_cost_per_acre' => 'decimal:2',
        'total_hours' => 'decimal:2',
        'hours_ytd' => 'decimal:2',
        'last_maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
    ];

    /**
     * Get the equipment usage records.
     */
    public function usageRecords()
    {
        return $this->hasMany(FieldEquipmentUsage::class, 'equipment_id');
    }

    /**
     * Get the equipment maintenance records.
     */
    public function maintenanceRecords()
    {
        return $this->hasMany(FieldEquipmentMaintenance::class, 'equipment_id');
    }

    /**
     * Get the equipment fuel records.
     */
    public function fuelRecords()
    {
        return $this->hasMany(FieldEquipmentFuel::class, 'equipment_id');
    }

    /**
     * Get the age of the equipment in years.
     *
     * @return float|null
     */
    public function getAgeYearsAttribute(): ?float
    {
        if (!$this->purchase_date) {
            return null;
        }
        
        return $this->purchase_date->diffInDays(now()) / 365.25;
    }

    /**
     * Get the remaining warranty in days.
     *
     * @return int|null
     */
    public function getRemainingWarrantyDaysAttribute(): ?int
    {
        if (!$this->warranty_expiry) {
            return null;
        }
        
        $today = now();
        
        if ($today > $this->warranty_expiry) {
            return 0;
        }
        
        return $today->diffInDays($this->warranty_expiry);
    }

    /**
     * Get the depreciation amount per year.
     *
     * @return float|null
     */
    public function getAnnualDepreciationAmountAttribute(): ?float
    {
        if (!$this->purchase_price || !$this->annual_depreciation_rate) {
            return null;
        }
        
        return $this->purchase_price * ($this->annual_depreciation_rate / 100);
    }

    /**
     * Get the total depreciation amount to date.
     *
     * @return float|null
     */
    public function getTotalDepreciationToDateAttribute(): ?float
    {
        if (!$this->annual_depreciation_amount || !$this->age_years) {
            return null;
        }
        
        $totalDepreciation = $this->annual_depreciation_amount * $this->age_years;
        
        // Ensure depreciation doesn't exceed purchase price
        return min($totalDepreciation, $this->purchase_price);
    }

    /**
     * Get the calculated current value based on depreciation.
     *
     * @return float|null
     */
    public function getCalculatedCurrentValueAttribute(): ?float
    {
        if (!$this->purchase_price || !$this->total_depreciation_to_date) {
            return null;
        }
        
        return max(0, $this->purchase_price - $this->total_depreciation_to_date);
    }

    /**
     * Get the days until next maintenance.
     *
     * @return int|null
     */
    public function getDaysUntilNextMaintenanceAttribute(): ?int
    {
        if (!$this->next_maintenance_date) {
            return null;
        }
        
        $today = now();
        
        if ($today > $this->next_maintenance_date) {
            return -$today->diffInDays($this->next_maintenance_date);
        }
        
        return $today->diffInDays($this->next_maintenance_date);
    }

    /**
     * Get the maintenance status.
     *
     * @return string|null
     */
    public function getMaintenanceStatusAttribute(): ?string
    {
        if (!$this->next_maintenance_date) {
            return null;
        }
        
        $daysUntil = $this->days_until_next_maintenance;
        
        if ($daysUntil < 0) {
            return 'Overdue';
        } elseif ($daysUntil <= 7) {
            return 'Due Soon';
        } elseif ($daysUntil <= 30) {
            return 'Upcoming';
        } else {
            return 'Scheduled';
        }
    }

    /**
     * Get the utilization rate (hours used / days owned).
     *
     * @return float|null
     */
    public function getUtilizationRateAttribute(): ?float
    {
        if (!$this->total_hours || !$this->purchase_date) {
            return null;
        }
        
        $daysOwned = $this->purchase_date->diffInDays(now());
        
        if ($daysOwned <= 0) {
            return null;
        }
        
        return $this->total_hours / $daysOwned;
    }

    /**
     * Get the daily operating cost.
     *
     * @return float|null
     */
    public function getDailyOperatingCostAttribute(): ?float
    {
        if (!$this->operating_cost_per_hour || !$this->utilization_rate) {
            return null;
        }
        
        return $this->operating_cost_per_hour * $this->utilization_rate * 24;
    }

    /**
     * Check if the equipment is a tractor.
     *
     * @return bool
     */
    public function getIsTractorAttribute(): bool
    {
        return $this->type === 'tractor';
    }

    /**
     * Check if the equipment is a harvester.
     *
     * @return bool
     */
    public function getIsHarvesterAttribute(): bool
    {
        return $this->type === 'harvester';
    }

    /**
     * Check if the equipment is a planter.
     *
     * @return bool
     */
    public function getIsPlanterAttribute(): bool
    {
        return $this->type === 'planter';
    }

    /**
     * Check if the equipment is a sprayer.
     *
     * @return bool
     */
    public function getIsSprayerAttribute(): bool
    {
        return $this->type === 'sprayer';
    }

    /**
     * Check if the equipment is irrigation equipment.
     *
     * @return bool
     */
    public function getIsIrrigationAttribute(): bool
    {
        return $this->type === 'irrigation';
    }

    /**
     * Check if the equipment is tillage equipment.
     *
     * @return bool
     */
    public function getIsTillageAttribute(): bool
    {
        return $this->type === 'tillage';
    }

    /**
     * Check if the equipment is transport equipment.
     *
     * @return bool
     */
    public function getIsTransportAttribute(): bool
    {
        return $this->type === 'transport';
    }

    /**
     * Check if the equipment is other equipment.
     *
     * @return bool
     */
    public function getIsOtherTypeAttribute(): bool
    {
        return $this->type === 'other';
    }

    /**
     * Check if the equipment is operational.
     *
     * @return bool
     */
    public function getIsOperationalAttribute(): bool
    {
        return $this->status === 'operational';
    }

    /**
     * Check if the equipment is in maintenance.
     *
     * @return bool
     */
    public function getIsInMaintenanceAttribute(): bool
    {
        return $this->status === 'maintenance';
    }

    /**
     * Check if the equipment is in repair.
     *
     * @return bool
     */
    public function getIsInRepairAttribute(): bool
    {
        return $this->status === 'repair';
    }

    /**
     * Check if the equipment is retired.
     *
     * @return bool
     */
    public function getIsRetiredAttribute(): bool
    {
        return $this->status === 'retired';
    }

    /**
     * Scope a query to only include equipment of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include equipment with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include operational equipment.
     */
    public function scopeOperational($query)
    {
        return $query->where('status', 'operational');
    }

    /**
     * Scope a query to only include equipment in maintenance.
     */
    public function scopeInMaintenance($query)
    {
        return $query->where('status', 'maintenance');
    }

    /**
     * Scope a query to only include equipment in repair.
     */
    public function scopeInRepair($query)
    {
        return $query->where('status', 'repair');
    }

    /**
     * Scope a query to only include retired equipment.
     */
    public function scopeRetired($query)
    {
        return $query->where('status', 'retired');
    }

    /**
     * Scope a query to only include tractors.
     */
    public function scopeTractors($query)
    {
        return $query->where('type', 'tractor');
    }

    /**
     * Scope a query to only include harvesters.
     */
    public function scopeHarvesters($query)
    {
        return $query->where('type', 'harvester');
    }

    /**
     * Scope a query to only include planters.
     */
    public function scopePlanters($query)
    {
        return $query->where('type', 'planter');
    }

    /**
     * Scope a query to only include sprayers.
     */
    public function scopeSprayers($query)
    {
        return $query->where('type', 'sprayer');
    }

    /**
     * Scope a query to only include irrigation equipment.
     */
    public function scopeIrrigation($query)
    {
        return $query->where('type', 'irrigation');
    }

    /**
     * Scope a query to only include tillage equipment.
     */
    public function scopeTillage($query)
    {
        return $query->where('type', 'tillage');
    }

    /**
     * Scope a query to only include transport equipment.
     */
    public function scopeTransport($query)
    {
        return $query->where('type', 'transport');
    }

    /**
     * Scope a query to only include other equipment.
     */
    public function scopeOtherType($query)
    {
        return $query->where('type', 'other');
    }

    /**
     * Scope a query to only include equipment with maintenance due.
     */
    public function scopeMaintenanceDue($query)
    {
        return $query->where('next_maintenance_date', '<=', now());
    }

    /**
     * Scope a query to only include equipment with maintenance due soon (within 7 days).
     */
    public function scopeMaintenanceDueSoon($query)
    {
        return $query->whereBetween('next_maintenance_date', [now(), now()->addDays(7)]);
    }

    /**
     * Scope a query to only include equipment with warranty still valid.
     */
    public function scopeUnderWarranty($query)
    {
        return $query->where('warranty_expiry', '>=', now());
    }

    /**
     * Scope a query to only include equipment with warranty expired.
     */
    public function scopeWarrantyExpired($query)
    {
        return $query->where('warranty_expiry', '<', now());
    }

    /**
     * Scope a query to only include equipment purchased within a date range.
     */
    public function scopePurchasedBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('purchase_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include equipment with a specific manufacturer.
     */
    public function scopeFromManufacturer($query, $manufacturer)
    {
        return $query->where('manufacturer', 'like', "%{$manufacturer}%");
    }

    /**
     * Scope a query to only include equipment with a specific model.
     */
    public function scopeWithModel($query, $model)
    {
        return $query->where('model', 'like', "%{$model}%");
    }

    /**
     * Scope a query to only include equipment with a specific serial number.
     */
    public function scopeWithSerialNumber($query, $serialNumber)
    {
        return $query->where('serial_number', $serialNumber);
    }

    /**
     * Scope a query to only include equipment with a specific storage location.
     */
    public function scopeInStorageLocation($query, $location)
    {
        return $query->where('storage_location', 'like', "%{$location}%");
    }

    /**
     * Scope a query to only include equipment with a specific operator.
     */
    public function scopeWithOperator($query, $operator)
    {
        return $query->where('operator', 'like', "%{$operator}%");
    }

    /**
     * Scope a query to only include equipment with a specific fuel type.
     */
    public function scopeWithFuelType($query, $fuelType)
    {
        return $query->where('fuel_type', 'like', "%{$fuelType}%");
    }
}
