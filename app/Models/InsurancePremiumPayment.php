<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsurancePremiumPayment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'policy_id',
        'user_id',
        'payment_id',
        'amount',
        'payment_method',
        'reference_number',
        'payment_date',
        'coverage_start_date',
        'coverage_end_date',
        'status',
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
        'payment_date' => 'date',
        'coverage_start_date' => 'date',
        'coverage_end_date' => 'date',
    ];

    /**
     * Get the policy that the payment is for.
     */
    public function policy(): BelongsTo
    {
        return $this->belongsTo(InsurancePolicy::class, 'policy_id');
    }

    /**
     * Get the user that created the payment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the cow through the policy.
     */
    public function cow()
    {
        return $this->policy->cow;
    }

    /**
     * Get the provider through the policy.
     */
    public function provider()
    {
        return $this->policy->provider;
    }

    /**
     * Get the coverage duration in days.
     *
     * @return int
     */
    public function getCoverageDurationDaysAttribute(): int
    {
        return $this->coverage_start_date->diffInDays($this->coverage_end_date) + 1; // +1 to include both start and end days
    }

    /**
     * Check if the coverage is active.
     *
     * @return bool
     */
    public function getIsCoverageActiveAttribute(): bool
    {
        return $this->coverage_start_date->isPast() && $this->coverage_end_date->isFuture();
    }

    /**
     * Check if the coverage is expired.
     *
     * @return bool
     */
    public function getIsCoverageExpiredAttribute(): bool
    {
        return $this->coverage_end_date->isPast();
    }

    /**
     * Scope a query to only include payments with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include payments with a specific payment method.
     */
    public function scopeWithPaymentMethod($query, $method)
    {
        return $query->where('payment_method', $method);
    }

    /**
     * Scope a query to only include payments from a specific date.
     */
    public function scopeDate($query, $date)
    {
        return $query->where('payment_date', $date);
    }

    /**
     * Scope a query to only include payments from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('payment_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include payments with active coverage.
     */
    public function scopeWithActiveCoverage($query)
    {
        return $query->where('coverage_start_date', '<=', now())
            ->where('coverage_end_date', '>=', now());
    }

    /**
     * Scope a query to only include payments with expired coverage.
     */
    public function scopeWithExpiredCoverage($query)
    {
        return $query->where('coverage_end_date', '<', now());
    }
}
