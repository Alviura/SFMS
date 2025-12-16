<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldEquipmentFuel extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'equipment_id',
        'employee_id',
        'user_id',
        'fuel_date',
        'fuel_time',
        'quantity',
        'fuel_type',
        'unit',
        'price_per_unit',
        'total_cost',
        'meter_reading',
        'distance_since_last_refuel',
        'hours_since_last_refuel',
        'fuel_efficiency',
        'fuel_consumption_rate',
        'fuel_station',
        'invoice_number',
        'receipt_file_path',
        'is_full_tank',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'fuel_date' => 'date',
        'fuel_time' => 'datetime:H:i',
        'quantity' => 'decimal:2',
        'price_per_unit' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'meter_reading' => 'decimal:2',
        'distance_since_last_refuel' => 'decimal:2',
        'hours_since_last_refuel' => 'decimal:2',
        'fuel_efficiency' => 'decimal:2',
        'fuel_consumption_rate' => 'decimal:2',
        'is_full_tank' => 'boolean',
    ];

    /**
     * Get the equipment that was refueled.
     */
    public function equipment(): BelongsTo
    {
        return $this->belongsTo(FieldEquipment::class, 'equipment_id');
    }

    /**
     * Get the employee who refueled the equipment.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who recorded the fuel entry.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the quantity in liters.
     *
     * @return float|null
     */
    public function getQuantityInLitersAttribute(): ?float
    {
        if ($this->quantity === null) {
            return null;
        }
        
        if ($this->unit === 'liter') {
            return $this->quantity;
        }
        
        // Convert gallons to liters
        return $this->quantity * 3.78541;
    }

    /**
     * Get the quantity in gallons.
     *
     * @return float|null
     */
    public function getQuantityInGallonsAttribute(): ?float
    {
        if ($this->quantity === null) {
            return null;
        }
        
        if ($this->unit === 'gallon') {
            return $this->quantity;
        }
        
        // Convert liters to gallons
        return $this->quantity * 0.264172;
    }

    /**
     * Get the price per liter.
     *
     * @return float|null
     */
    public function getPricePerLiterAttribute(): ?float
    {
        if ($this->price_per_unit === null) {
            return null;
        }
        
        if ($this->unit === 'liter') {
            return $this->price_per_unit;
        }
        
        // Convert price per gallon to price per liter
        return $this->price_per_unit / 3.78541;
    }

    /**
     * Get the price per gallon.
     *
     * @return float|null
     */
    public function getPricePerGallonAttribute(): ?float
    {
        if ($this->price_per_unit === null) {
            return null;
        }
        
        if ($this->unit === 'gallon') {
            return $this->price_per_unit;
        }
        
        // Convert price per liter to price per gallon
        return $this->price_per_unit * 3.78541;
    }

    /**
     * Get the calculated total cost.
     *
     * @return float|null
     */
    public function getCalculatedTotalCostAttribute(): ?float
    {
        if ($this->quantity === null || $this->price_per_unit === null) {
            return null;
        }
        
        return $this->quantity * $this->price_per_unit;
    }

    /**
     * Get the calculated fuel efficiency (distance/quantity).
     *
     * @return float|null
     */
    public function getCalculatedFuelEfficiencyAttribute(): ?float
    {
        if ($this->distance_since_last_refuel === null || $this->quantity === null || $this->quantity == 0) {
            return null;
        }
        
        return $this->distance_since_last_refuel / $this->quantity;
    }

    /**
     * Get the calculated fuel consumption rate (quantity/hours).
     *
     * @return float|null
     */
    public function getCalculatedFuelConsumptionRateAttribute(): ?float
    {
        if ($this->hours_since_last_refuel === null || $this->quantity === null || $this->hours_since_last_refuel == 0) {
            return null;
        }
        
        return $this->quantity / $this->hours_since_last_refuel;
    }

    /**
     * Get the cost per distance.
     *
     * @return float|null
     */
    public function getCostPerDistanceAttribute(): ?float
    {
        if ($this->total_cost === null || $this->distance_since_last_refuel === null || $this->distance_since_last_refuel == 0) {
            return null;
        }
        
        return $this->total_cost / $this->distance_since_last_refuel;
    }

    /**
     * Get the cost per hour.
     *
     * @return float|null
     */
    public function getCostPerHourAttribute(): ?float
    {
        if ($this->total_cost === null || $this->hours_since_last_refuel === null || $this->hours_since_last_refuel == 0) {
            return null;
        }
        
        return $this->total_cost / $this->hours_since_last_refuel;
    }

    /**
     * Check if the unit is liter.
     *
     * @return bool
     */
    public function getIsLiterAttribute(): bool
    {
        return $this->unit === 'liter';
    }

    /**
     * Check if the unit is gallon.
     *
     * @return bool
     */
    public function getIsGallonAttribute(): bool
    {
        return $this->unit === 'gallon';
    }

    /**
     * Get the fuel efficiency in miles per gallon.
     *
     * @return float|null
     */
    public function getFuelEfficiencyMpgAttribute(): ?float
    {
        if ($this->fuel_efficiency === null) {
            return null;
        }
        
        if ($this->unit === 'gallon') {
            // Convert km/gallon to miles/gallon
            return $this->fuel_efficiency * 0.621371;
        }
        
        // Convert km/liter to miles/gallon
        return $this->fuel_efficiency * 0.621371 * 3.78541;
    }

    /**
     * Get the fuel efficiency in kilometers per liter.
     *
     * @return float|null
     */
    public function getFuelEfficiencyKplAttribute(): ?float
    {
        if ($this->fuel_efficiency === null) {
            return null;
        }
        
        if ($this->unit === 'liter') {
            return $this->fuel_efficiency;
        }
        
        // Convert km/gallon to km/liter
        return $this->fuel_efficiency / 3.78541;
    }

    /**
     * Get the fuel consumption rate in liters per hour.
     *
     * @return float|null
     */
    public function getFuelConsumptionRateLphAttribute(): ?float
    {
        if ($this->fuel_consumption_rate === null) {
            return null;
        }
        
        if ($this->unit === 'liter') {
            return $this->fuel_consumption_rate;
        }
        
        // Convert gallons/hour to liters/hour
        return $this->fuel_consumption_rate * 3.78541;
    }

    /**
     * Get the fuel consumption rate in gallons per hour.
     *
     * @return float|null
     */
    public function getFuelConsumptionRateGphAttribute(): ?float
    {
        if ($this->fuel_consumption_rate === null) {
            return null;
        }
        
        if ($this->unit === 'gallon') {
            return $this->fuel_consumption_rate;
        }
        
        // Convert liters/hour to gallons/hour
        return $this->fuel_consumption_rate * 0.264172;
    }

    /**
     * Scope a query to only include fuel entries for a specific equipment.
     */
    public function scopeForEquipment($query, $equipmentId)
    {
        return $query->where('equipment_id', $equipmentId);
    }

    /**
     * Scope a query to only include fuel entries by a specific employee.
     */
    public function scopeByEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Scope a query to only include fuel entries recorded by a specific user.
     */
    public function scopeRecordedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include fuel entries on a specific date.
     */
    public function scopeOnDate($query, $date)
    {
        return $query->where('fuel_date', $date);
    }

    /**
     * Scope a query to only include fuel entries within a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('fuel_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include fuel entries with a specific fuel type.
     */
    public function scopeWithFuelType($query, $fuelType)
    {
        return $query->where('fuel_type', 'like', "%{$fuelType}%");
    }

    /**
     * Scope a query to only include fuel entries with a specific unit.
     */
    public function scopeWithUnit($query, $unit)
    {
        return $query->where('unit', $unit);
    }

    /**
     * Scope a query to only include fuel entries with liters as the unit.
     */
    public function scopeInLiters($query)
    {
        return $query->where('unit', 'liter');
    }

    /**
     * Scope a query to only include fuel entries with gallons as the unit.
     */
    public function scopeInGallons($query)
    {
        return $query->where('unit', 'gallon');
    }

    /**
     * Scope a query to only include fuel entries with a specific fuel station.
     */
    public function scopeFromStation($query, $station)
    {
        return $query->where('fuel_station', 'like', "%{$station}%");
    }

    /**
     * Scope a query to only include fuel entries with a specific invoice number.
     */
    public function scopeWithInvoiceNumber($query, $invoiceNumber)
    {
        return $query->where('invoice_number', $invoiceNumber);
    }

    /**
     * Scope a query to only include full tank refuels.
     */
    public function scopeFullTank($query)
    {
        return $query->where('is_full_tank', true);
    }

    /**
     * Scope a query to only include partial refuels.
     */
    public function scopePartialRefuel($query)
    {
        return $query->where('is_full_tank', false);
    }

    /**
     * Scope a query to only include fuel entries with quantity in a specific range.
     */
    public function scopeWithQuantityRange($query, $min, $max)
    {
        return $query->whereBetween('quantity', [$min, $max]);
    }

    /**
     * Scope a query to only include fuel entries with price per unit in a specific range.
     */
    public function scopeWithPriceRange($query, $min, $max)
    {
        return $query->whereBetween('price_per_unit', [$min, $max]);
    }

    /**
     * Scope a query to only include fuel entries with total cost in a specific range.
     */
    public function scopeWithTotalCostRange($query, $min, $max)
    {
        return $query->whereBetween('total_cost', [$min, $max]);
    }

    /**
     * Scope a query to only include fuel entries with meter reading in a specific range.
     */
    public function scopeWithMeterReadingRange($query, $min, $max)
    {
        return $query->whereBetween('meter_reading', [$min, $max]);
    }

    /**
     * Scope a query to only include fuel entries with fuel efficiency in a specific range.
     */
    public function scopeWithFuelEfficiencyRange($query, $min, $max)
    {
        return $query->whereBetween('fuel_efficiency', [$min, $max]);
    }

    /**
     * Scope a query to only include fuel entries with fuel consumption rate in a specific range.
     */
    public function scopeWithFuelConsumptionRateRange($query, $min, $max)
    {
        return $query->whereBetween('fuel_consumption_rate', [$min, $max]);
    }
}
