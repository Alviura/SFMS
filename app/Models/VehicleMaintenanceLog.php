<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleMaintenanceLog extends Model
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
        'maintenance_type',
        'service_type',
        'service_provider',
        'service_provider_contact',
        'description',
        'parts_replaced',
        'parts_cost',
        'labor_cost',
        'labor_hours',
        'labor_rate',
        'other_costs',
        'total_cost',
        'cost',
        'odometer_reading',
        'maintenance_date',
        'start_time',
        'end_time',
        'status',
        'next_maintenance_date',
        'next_service_date',
        'next_service_odometer',
        'warranty_expiry',
        'technician',
        'invoice_number',
        'invoice_path',
        'images_path',
        'notes',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'parts_cost' => 'decimal:2',
        'labor_cost' => 'decimal:2',
        'labor_hours' => 'decimal:2',
        'labor_rate' => 'decimal:2',
        'other_costs' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'odometer_reading' => 'decimal:2',
        'next_service_odometer' => 'decimal:2',
        'maintenance_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'next_maintenance_date' => 'date',
        'next_service_date' => 'date',
        'warranty_expiry' => 'date',
    ];

    /**
     * Get the vehicle that the maintenance log is for.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get the employee who performed or supervised the maintenance.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who recorded the maintenance log.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the formatted maintenance date.
     *
     * @return string
     */
    public function getFormattedMaintenanceDateAttribute(): string
    {
        return $this->maintenance_date->format('Y-m-d');
    }

    /**
     * Get the formatted next maintenance date.
     *
     * @return string|null
     */
    public function getFormattedNextMaintenanceDateAttribute(): ?string
    {
        return $this->next_maintenance_date ? $this->next_maintenance_date->format('Y-m-d') : null;
    }

    /**
     * Get the maintenance duration in minutes.
     *
     * @return int|null
     */
    public function getDurationMinutesAttribute(): ?int
    {
        if (!$this->start_time || !$this->end_time) {
            return null;
        }
        return $this->start_time->diffInMinutes($this->end_time);
    }

    /**
     * Get the maintenance duration in hours.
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
     * Check if the maintenance is completed.
     *
     * @return bool
     */
    public function getIsCompletedAttribute(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if the maintenance is in progress.
     *
     * @return bool
     */
    public function getIsInProgressAttribute(): bool
    {
        return $this->status === 'in_progress';
    }

    /**
     * Check if the maintenance is scheduled.
     *
     * @return bool
     */
    public function getIsScheduledAttribute(): bool
    {
        return $this->status === 'scheduled';
    }

    /**
     * Check if the maintenance is cancelled.
     *
     * @return bool
     */
    public function getIsCancelledAttribute(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Check if the next maintenance is due (i.e., the next maintenance date is in the past).
     *
     * @return bool
     */
    public function getIsNextMaintenanceDueAttribute(): bool
    {
        return $this->next_maintenance_date && $this->next_maintenance_date->isPast();
    }

    /**
     * Check if the next maintenance is due soon (e.g., within 7 days).
     *
     * @return bool
     */
    public function getIsNextMaintenanceDueSoonAttribute(): bool
    {
        return $this->next_maintenance_date && 
               $this->next_maintenance_date->isFuture() && 
               $this->next_maintenance_date->diffInDays(now()) <= 7;
    }

    /**
     * Get the days until the next maintenance.
     *
     * @return int|null
     */
    public function getDaysUntilNextMaintenanceAttribute(): ?int
    {
        if (!$this->next_maintenance_date) {
            return null;
        }
        return now()->diffInDays($this->next_maintenance_date, false);
    }

    /**
     * Scope a query to only include maintenance logs with a specific maintenance type.
     */
    public function scopeWithMaintenanceType($query, $type)
    {
        return $query->where('maintenance_type', $type);
    }

    /**
     * Scope a query to only include maintenance logs with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include maintenance logs from a specific date.
     */
    public function scopeDate($query, $date)
    {
        return $query->where('maintenance_date', $date);
    }

    /**
     * Scope a query to only include maintenance logs from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('maintenance_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include maintenance logs for a specific vehicle.
     */
    public function scopeForVehicle($query, $vehicleId)
    {
        return $query->where('vehicle_id', $vehicleId);
    }

    /**
     * Scope a query to only include maintenance logs performed by a specific employee.
     */
    public function scopePerformedBy($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Scope a query to only include maintenance logs recorded by a specific user.
     */
    public function scopeRecordedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include maintenance logs with a specific service provider.
     */
    public function scopeWithServiceProvider($query, $provider)
    {
        return $query->where('service_provider', $provider);
    }

    /**
     * Scope a query to only include completed maintenance logs.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope a query to only include in-progress maintenance logs.
     */
    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    /**
     * Scope a query to only include scheduled maintenance logs.
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    /**
     * Scope a query to only include cancelled maintenance logs.
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Scope a query to only include maintenance logs with due next maintenance.
     */
    public function scopeWithDueNextMaintenance($query)
    {
        return $query->where('next_maintenance_date', '<', now());
    }

    /**
     * Scope a query to only include maintenance logs with next maintenance due soon.
     */
    public function scopeWithNextMaintenanceDueSoon($query, $days = 7)
    {
        return $query->whereBetween('next_maintenance_date', [now(), now()->addDays($days)]);
    }
}
