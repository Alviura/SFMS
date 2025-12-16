<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleFuelLog extends Model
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
        'milk_transportation_id',
        'fuel_type',
        'quantity',
        'cost_per_liter',
        'total_cost',
        'fuel_station',
        'odometer_reading',
        'fill_date',
        'fill_time',
        'receipt_number',
        'receipt_path',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'decimal:2',
        'cost_per_liter' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'odometer_reading' => 'decimal:2',
        'fill_date' => 'date',
        'fill_time' => 'datetime:H:i',
    ];

    /**
     * Get the vehicle that the fuel log is for.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get the employee (driver) who filled the fuel.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who recorded the fuel log.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the milk transportation trip that the fuel log is related to.
     */
    public function milkTransportation(): BelongsTo
    {
        return $this->belongsTo(MilkTransportation::class);
    }

    /**
     * Get the formatted fill date and time.
     *
     * @return string
     */
    public function getFormattedFillDateTimeAttribute(): string
    {
        return $this->fill_date->format('Y-m-d') . ' ' . $this->fill_time->format('H:i');
    }

    /**
     * Get the distance traveled since the last fuel fill (if odometer readings are available).
     *
     * @return float|null
     */
    public function getDistanceTraveledAttribute(): ?float
    {
        if (!$this->odometer_reading) {
            return null;
        }

        $previousFill = self::where('vehicle_id', $this->vehicle_id)
            ->where('fill_date', '<', $this->fill_date)
            ->orWhere(function ($query) {
                $query->where('fill_date', $this->fill_date)
                    ->where('fill_time', '<', $this->fill_time);
            })
            ->where('odometer_reading', '!=', null)
            ->orderBy('fill_date', 'desc')
            ->orderBy('fill_time', 'desc')
            ->first();

        if (!$previousFill || !$previousFill->odometer_reading) {
            return null;
        }

        return $this->odometer_reading - $previousFill->odometer_reading;
    }

    /**
     * Get the fuel efficiency (km/l) based on the distance traveled and quantity.
     *
     * @return float|null
     */
    public function getFuelEfficiencyAttribute(): ?float
    {
        if (!$this->distance_traveled || !$this->quantity) {
            return null;
        }

        return $this->distance_traveled / $this->quantity;
    }

    /**
     * Get the cost per kilometer.
     *
     * @return float|null
     */
    public function getCostPerKilometerAttribute(): ?float
    {
        if (!$this->distance_traveled || !$this->total_cost) {
            return null;
        }

        return $this->total_cost / $this->distance_traveled;
    }

    /**
     * Scope a query to only include fuel logs with a specific fuel type.
     */
    public function scopeWithFuelType($query, $type)
    {
        return $query->where('fuel_type', $type);
    }

    /**
     * Scope a query to only include fuel logs from a specific date.
     */
    public function scopeDate($query, $date)
    {
        return $query->where('fill_date', $date);
    }

    /**
     * Scope a query to only include fuel logs from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('fill_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include fuel logs for a specific vehicle.
     */
    public function scopeForVehicle($query, $vehicleId)
    {
        return $query->where('vehicle_id', $vehicleId);
    }

    /**
     * Scope a query to only include fuel logs filled by a specific employee.
     */
    public function scopeFilledBy($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Scope a query to only include fuel logs recorded by a specific user.
     */
    public function scopeRecordedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include fuel logs related to a specific milk transportation trip.
     */
    public function scopeForTransportation($query, $transportationId)
    {
        return $query->where('milk_transportation_id', $transportationId);
    }

    /**
     * Scope a query to only include fuel logs from a specific fuel station.
     */
    public function scopeFromStation($query, $station)
    {
        return $query->where('fuel_station', $station);
    }
}
