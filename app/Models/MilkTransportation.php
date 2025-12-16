<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MilkTransportation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'vehicle_id',
        'employee_id',
        'user_id',
        'transportation_id',
        'quantity',
        'origin',
        'destination',
        'route_taken',
        'temperature',
        'milk_type',
        'status',
        'delivered_quantity',
        'failure_reason',
        'transportation_date',
        'departure_time',
        'arrival_time',
        'distance',
        'fuel_used',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'decimal:2',
        'temperature' => 'decimal:2',
        'delivered_quantity' => 'decimal:2',
        'transportation_date' => 'date',
        'departure_time' => 'datetime:H:i',
        'arrival_time' => 'datetime:H:i',
        'distance' => 'decimal:2',
        'fuel_used' => 'decimal:2',
    ];

    /**
     * Get the vehicle used for the transportation.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get the employee (driver) assigned to the transportation.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who recorded the transportation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the delivery success rate (delivered quantity / quantity).
     *
     * @return float|null
     */
    public function getDeliverySuccessRateAttribute(): ?float
    {
        if (!$this->delivered_quantity || !$this->quantity) {
            return null;
        }
        return $this->delivered_quantity / $this->quantity;
    }

    /**
     * Get the delivery loss (quantity - delivered quantity).
     *
     * @return float|null
     */
    public function getDeliveryLossAttribute(): ?float
    {
        if (!$this->delivered_quantity) {
            return null;
        }
        return $this->quantity - $this->delivered_quantity;
    }

    /**
     * Get the transportation duration in minutes.
     *
     * @return int|null
     */
    public function getDurationMinutesAttribute(): ?int
    {
        if (!$this->arrival_time) {
            return null;
        }
        return $this->departure_time->diffInMinutes($this->arrival_time);
    }

    /**
     * Get the transportation duration in hours.
     *
     * @return float|null
     */
    public function getDurationHoursAttribute(): ?float
    {
        if (!$this->duration_minutes) {
            return null;
        }
        return $this->duration_minutes / 60;
    }

    /**
     * Get the average speed (km/h).
     *
     * @return float|null
     */
    public function getAverageSpeedAttribute(): ?float
    {
        if (!$this->distance || !$this->duration_hours) {
            return null;
        }
        return $this->distance / $this->duration_hours;
    }

    /**
     * Get the fuel efficiency (km/l).
     *
     * @return float|null
     */
    public function getFuelEfficiencyAttribute(): ?float
    {
        if (!$this->distance || !$this->fuel_used) {
            return null;
        }
        return $this->distance / $this->fuel_used;
    }

    /**
     * Check if the transportation was successful.
     *
     * @return bool
     */
    public function getIsSuccessfulAttribute(): bool
    {
        return $this->status === 'successful';
    }

    /**
     * Check if the transportation failed.
     *
     * @return bool
     */
    public function getIsFailedAttribute(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * Check if the transportation was partial.
     *
     * @return bool
     */
    public function getIsPartialAttribute(): bool
    {
        return $this->status === 'partial';
    }

    /**
     * Check if the transportation is in progress.
     *
     * @return bool
     */
    public function getIsInProgressAttribute(): bool
    {
        return $this->status === 'in_progress';
    }

    /**
     * Check if the transportation is scheduled.
     *
     * @return bool
     */
    public function getIsScheduledAttribute(): bool
    {
        return $this->status === 'scheduled';
    }

    /**
     * Scope a query to only include transportations with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include transportations with a specific milk type.
     */
    public function scopeWithMilkType($query, $type)
    {
        return $query->where('milk_type', $type);
    }

    /**
     * Scope a query to only include transportations from a specific date.
     */
    public function scopeDate($query, $date)
    {
        return $query->where('transportation_date', $date);
    }

    /**
     * Scope a query to only include transportations from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('transportation_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include transportations with a specific vehicle.
     */
    public function scopeWithVehicle($query, $vehicleId)
    {
        return $query->where('vehicle_id', $vehicleId);
    }

    /**
     * Scope a query to only include transportations with a specific employee.
     */
    public function scopeWithEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Scope a query to only include transportations with a specific origin.
     */
    public function scopeFromOrigin($query, $origin)
    {
        return $query->where('origin', $origin);
    }

    /**
     * Scope a query to only include transportations with a specific destination.
     */
    public function scopeToDestination($query, $destination)
    {
        return $query->where('destination', $destination);
    }

    /**
     * Scope a query to only include successful transportations.
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'successful');
    }

    /**
     * Scope a query to only include failed transportations.
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope a query to only include partial transportations.
     */
    public function scopePartial($query)
    {
        return $query->where('status', 'partial');
    }

    /**
     * Scope a query to only include in-progress transportations.
     */
    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    /**
     * Scope a query to only include scheduled transportations.
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }
}
