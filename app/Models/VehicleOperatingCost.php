<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleOperatingCost extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'vehicle_id',
        'user_id',
        'cost_type',
        'cost_name',
        'description',
        'amount',
        'cost_date',
        'expiry_date',
        'is_recurring',
        'recurrence_period',
        'payment_method',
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
        'amount' => 'decimal:2',
        'cost_date' => 'date',
        'expiry_date' => 'date',
        'is_recurring' => 'boolean',
    ];

    /**
     * Get the vehicle that the operating cost is for.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get the user who recorded the operating cost.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the formatted cost date.
     *
     * @return string
     */
    public function getFormattedCostDateAttribute(): string
    {
        return $this->cost_date->format('Y-m-d');
    }

    /**
     * Get the formatted expiry date.
     *
     * @return string|null
     */
    public function getFormattedExpiryDateAttribute(): ?string
    {
        return $this->expiry_date ? $this->expiry_date->format('Y-m-d') : null;
    }

    /**
     * Check if the cost is expired.
     *
     * @return bool
     */
    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    /**
     * Check if the cost is expiring soon (e.g., within 30 days).
     *
     * @return bool
     */
    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->expiry_date && 
               $this->expiry_date->isFuture() && 
               $this->expiry_date->diffInDays(now()) <= 30;
    }

    /**
     * Get the days until expiry.
     *
     * @return int|null
     */
    public function getDaysUntilExpiryAttribute(): ?int
    {
        if (!$this->expiry_date) {
            return null;
        }
        return now()->diffInDays($this->expiry_date, false);
    }

    /**
     * Get the next recurrence date based on the recurrence period.
     *
     * @return \Illuminate\Support\Carbon|null
     */
    public function getNextRecurrenceDateAttribute()
    {
        if (!$this->is_recurring || !$this->recurrence_period || !$this->cost_date) {
            return null;
        }

        switch ($this->recurrence_period) {
            case 'monthly':
                return $this->cost_date->addMonth();
            case 'quarterly':
                return $this->cost_date->addMonths(3);
            case 'semi_annually':
                return $this->cost_date->addMonths(6);
            case 'annually':
                return $this->cost_date->addYear();
            default:
                return null;
        }
    }

    /**
     * Scope a query to only include operating costs with a specific cost type.
     */
    public function scopeWithCostType($query, $type)
    {
        return $query->where('cost_type', $type);
    }

    /**
     * Scope a query to only include operating costs from a specific date.
     */
    public function scopeDate($query, $date)
    {
        return $query->where('cost_date', $date);
    }

    /**
     * Scope a query to only include operating costs from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('cost_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include operating costs for a specific vehicle.
     */
    public function scopeForVehicle($query, $vehicleId)
    {
        return $query->where('vehicle_id', $vehicleId);
    }

    /**
     * Scope a query to only include operating costs recorded by a specific user.
     */
    public function scopeRecordedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include recurring operating costs.
     */
    public function scopeRecurring($query)
    {
        return $query->where('is_recurring', true);
    }

    /**
     * Scope a query to only include non-recurring operating costs.
     */
    public function scopeNonRecurring($query)
    {
        return $query->where('is_recurring', false);
    }

    /**
     * Scope a query to only include operating costs with a specific recurrence period.
     */
    public function scopeWithRecurrencePeriod($query, $period)
    {
        return $query->where('recurrence_period', $period);
    }

    /**
     * Scope a query to only include operating costs with a specific payment method.
     */
    public function scopeWithPaymentMethod($query, $method)
    {
        return $query->where('payment_method', $method);
    }

    /**
     * Scope a query to only include expired operating costs.
     */
    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<', now());
    }

    /**
     * Scope a query to only include operating costs expiring soon.
     */
    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->whereBetween('expiry_date', [now(), now()->addDays($days)]);
    }
}
