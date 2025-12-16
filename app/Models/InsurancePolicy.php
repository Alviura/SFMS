<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InsurancePolicy extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'cow_id',
        'provider_id',
        'user_id',
        'policy_number',
        'insured_value',
        'coverage_type',
        'start_date',
        'end_date',
        'premium_amount',
        'payment_frequency',
        'is_active',
        'auto_renewal',
        'document_path',
        'medical_certificate_path',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'insured_value' => 'decimal:2',
        'premium_amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'auto_renewal' => 'boolean',
    ];

    /**
     * Get the cow that is insured.
     */
    public function cow(): BelongsTo
    {
        return $this->belongsTo(Cow::class);
    }

    /**
     * Get the insurance provider.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(InsuranceProvider::class, 'provider_id');
    }

    /**
     * Get the user that created the policy.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the premium payments for this policy.
     */
    public function premiumPayments(): HasMany
    {
        return $this->hasMany(InsurancePremiumPayment::class, 'policy_id');
    }

    /**
     * Get the claims for this policy.
     */
    public function claims(): HasMany
    {
        return $this->hasMany(InsuranceClaim::class, 'policy_id');
    }

    /**
     * Check if the policy is expired.
     *
     * @return bool
     */
    public function getIsExpiredAttribute(): bool
    {
        return $this->end_date->isPast();
    }

    /**
     * Check if the policy is expiring soon (e.g., within 30 days).
     *
     * @return bool
     */
    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->end_date->diffInDays(now()) <= 30 && $this->end_date->isFuture();
    }

    /**
     * Get the duration of the policy in days.
     *
     * @return int
     */
    public function getDurationDaysAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1; // +1 to include both start and end days
    }

    /**
     * Get the total premiums paid for this policy.
     *
     * @return float
     */
    public function getTotalPremiumsPaidAttribute(): float
    {
        return $this->premiumPayments()->sum('amount');
    }

    /**
     * Get the total claims paid for this policy.
     *
     * @return float
     */
    public function getTotalClaimsPaidAttribute(): float
    {
        return $this->claims()->where('status', 'settled')->sum('settlement_amount');
    }

    /**
     * Scope a query to only include active policies.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive policies.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope a query to only include expired policies.
     */
    public function scopeExpired($query)
    {
        return $query->where('end_date', '<', now());
    }

    /**
     * Scope a query to only include policies expiring soon.
     */
    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->whereBetween('end_date', [now(), now()->addDays($days)]);
    }

    /**
     * Scope a query to only include policies with a specific coverage type.
     */
    public function scopeWithCoverageType($query, $type)
    {
        return $query->where('coverage_type', $type);
    }

    /**
     * Scope a query to only include policies with auto-renewal enabled.
     */
    public function scopeWithAutoRenewal($query)
    {
        return $query->where('auto_renewal', true);
    }
}
