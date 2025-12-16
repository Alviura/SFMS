<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InsuranceProvider extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'contact_person',
        'phone',
        'email',
        'address',
        'policy_types_offered',
        'agent_name',
        'agent_phone',
        'agent_email',
        'is_active',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the insurance policies for this provider.
     */
    public function insurancePolicies(): HasMany
    {
        return $this->hasMany(InsurancePolicy::class, 'provider_id');
    }

    /**
     * Get the insurance claims for this provider.
     */
    public function insuranceClaims(): HasMany
    {
        return $this->hasMany(InsuranceClaim::class, 'provider_id');
    }

    /**
     * Get the interaction logs for this provider.
     */
    public function interactionLogs(): HasMany
    {
        return $this->hasMany(InsuranceInteractionLog::class, 'provider_id');
    }

    /**
     * Get the full name of the provider (name + contact person).
     *
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return $this->contact_person ? "{$this->name} ({$this->contact_person})" : $this->name;
    }

    /**
     * Get the total number of active policies with this provider.
     *
     * @return int
     */
    public function getActivePoliciesCountAttribute(): int
    {
        return $this->insurancePolicies()->where('is_active', true)->count();
    }

    /**
     * Get the total value of active policies with this provider.
     *
     * @return float
     */
    public function getActivePoliciesValueAttribute(): float
    {
        return $this->insurancePolicies()->where('is_active', true)->sum('insured_value');
    }

    /**
     * Get the total premiums paid to this provider.
     *
     * @return float
     */
    public function getTotalPremiumsPaidAttribute(): float
    {
        return $this->insurancePolicies()->withSum('premiumPayments', 'amount')->get()->sum('premium_payments_sum_amount');
    }

    /**
     * Get the total claims paid by this provider.
     *
     * @return float
     */
    public function getTotalClaimsPaidAttribute(): float
    {
        return $this->insuranceClaims()->where('status', 'settled')->sum('settlement_amount');
    }

    /**
     * Scope a query to only include active providers.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive providers.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope a query to only include providers with active policies.
     */
    public function scopeWithActivePolicies($query)
    {
        return $query->whereHas('insurancePolicies', function ($query) {
            $query->where('is_active', true);
        });
    }
}
