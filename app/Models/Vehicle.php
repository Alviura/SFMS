<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'vehicle_id',
        'type',
        'make',
        'model',
        'year',
        'registration_number',
        'purchase_cost',
        'purchase_date',
        'employee_id',
        'capacity',
        'insurance_expiry',
        'inspection_expiry',
        'is_active',
        'image_path',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'purchase_cost' => 'decimal:2',
        'capacity' => 'decimal:2',
        'purchase_date' => 'date',
        'insurance_expiry' => 'date',
        'inspection_expiry' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the employee (driver) assigned to this vehicle.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the milk transportation logs for this vehicle.
     */
    public function milkTransportations(): HasMany
    {
        return $this->hasMany(MilkTransportation::class);
    }

    /**
     * Get the fuel logs for this vehicle.
     */
    public function fuelLogs(): HasMany
    {
        return $this->hasMany(VehicleFuelLog::class);
    }

    /**
     * Get the maintenance logs for this vehicle.
     */
    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(VehicleMaintenanceLog::class);
    }

    /**
     * Get the operating cost logs for this vehicle.
     */
    public function operatingCostLogs(): HasMany
    {
        return $this->hasMany(VehicleOperatingCost::class);
    }

    /**
     * Get the full name of the vehicle (make + model + year).
     *
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        $parts = [];
        if ($this->make) $parts[] = $this->make;
        if ($this->model) $parts[] = $this->model;
        if ($this->year) $parts[] = $this->year;
        
        return implode(' ', $parts) ?: 'Unknown Vehicle';
    }

    /**
     * Check if the vehicle's insurance is expired.
     *
     * @return bool
     */
    public function getIsInsuranceExpiredAttribute(): bool
    {
        return $this->insurance_expiry && $this->insurance_expiry->isPast();
    }

    /**
     * Check if the vehicle's inspection is expired.
     *
     * @return bool
     */
    public function getIsInspectionExpiredAttribute(): bool
    {
        return $this->inspection_expiry && $this->inspection_expiry->isPast();
    }

    /**
     * Check if the vehicle's insurance is expiring soon (e.g., within 30 days).
     *
     * @return bool
     */
    public function getIsInsuranceExpiringSoonAttribute(): bool
    {
        return $this->insurance_expiry && 
               $this->insurance_expiry->isFuture() && 
               $this->insurance_expiry->diffInDays(now()) <= 30;
    }

    /**
     * Check if the vehicle's inspection is expiring soon (e.g., within 30 days).
     *
     * @return bool
     */
    public function getIsInspectionExpiringSoonAttribute(): bool
    {
        return $this->inspection_expiry && 
               $this->inspection_expiry->isFuture() && 
               $this->inspection_expiry->diffInDays(now()) <= 30;
    }

    /**
     * Get the total fuel cost for this vehicle.
     *
     * @return float
     */
    public function getTotalFuelCostAttribute(): float
    {
        return $this->fuelLogs()->sum('total_cost');
    }

    /**
     * Get the total maintenance cost for this vehicle.
     *
     * @return float
     */
    public function getTotalMaintenanceCostAttribute(): float
    {
        return $this->maintenanceLogs()->sum('total_cost');
    }

    /**
     * Get the total operating cost for this vehicle.
     *
     * @return float
     */
    public function getTotalOperatingCostAttribute(): float
    {
        return $this->operatingCostLogs()->sum('amount');
    }

    /**
     * Get the total milk transported by this vehicle.
     *
     * @return float
     */
    public function getTotalMilkTransportedAttribute(): float
    {
        return $this->milkTransportations()->sum('quantity');
    }

    /**
     * Get the cost per liter transported.
     *
     * @return float|null
     */
    public function getCostPerLiterAttribute(): ?float
    {
        $totalMilk = $this->total_milk_transported;
        $totalCost = $this->total_fuel_cost + $this->total_maintenance_cost + $this->total_operating_cost;
        
        return $totalMilk > 0 ? $totalCost / $totalMilk : null;
    }

    /**
     * Scope a query to only include active vehicles.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive vehicles.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope a query to only include vehicles with expired insurance.
     */
    public function scopeWithExpiredInsurance($query)
    {
        return $query->where('insurance_expiry', '<', now());
    }

    /**
     * Scope a query to only include vehicles with expired inspection.
     */
    public function scopeWithExpiredInspection($query)
    {
        return $query->where('inspection_expiry', '<', now());
    }

    /**
     * Scope a query to only include vehicles with insurance expiring soon.
     */
    public function scopeWithInsuranceExpiringSoon($query, $days = 30)
    {
        return $query->whereBetween('insurance_expiry', [now(), now()->addDays($days)]);
    }

    /**
     * Scope a query to only include vehicles with inspection expiring soon.
     */
    public function scopeWithInspectionExpiringSoon($query, $days = 30)
    {
        return $query->whereBetween('inspection_expiry', [now(), now()->addDays($days)]);
    }

    /**
     * Scope a query to only include vehicles of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include vehicles assigned to a specific employee.
     */
    public function scopeAssignedTo($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }
}
