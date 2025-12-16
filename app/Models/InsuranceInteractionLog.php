<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsuranceInteractionLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'provider_id',
        'policy_id',
        'claim_id',
        'user_id',
        'interaction_type',
        'contact_person',
        'description',
        'interaction_date',
        'interaction_time',
        'outcome',
        'document_path',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'interaction_date' => 'date',
        'interaction_time' => 'datetime:H:i',
    ];

    /**
     * Get the provider that the interaction is with.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(InsuranceProvider::class, 'provider_id');
    }

    /**
     * Get the policy that the interaction is related to.
     */
    public function policy(): BelongsTo
    {
        return $this->belongsTo(InsurancePolicy::class, 'policy_id');
    }

    /**
     * Get the claim that the interaction is related to.
     */
    public function claim(): BelongsTo
    {
        return $this->belongsTo(InsuranceClaim::class, 'claim_id');
    }

    /**
     * Get the user that logged the interaction.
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
        return $this->policy ? $this->policy->cow : null;
    }

    /**
     * Get the formatted interaction date and time.
     *
     * @return string
     */
    public function getFormattedInteractionDateTimeAttribute(): string
    {
        return $this->interaction_date->format('Y-m-d') . ' ' . $this->interaction_time->format('H:i');
    }

    /**
     * Check if the interaction has a positive outcome.
     *
     * @return bool
     */
    public function getIsPositiveAttribute(): bool
    {
        return $this->outcome === 'positive';
    }

    /**
     * Check if the interaction has a negative outcome.
     *
     * @return bool
     */
    public function getIsNegativeAttribute(): bool
    {
        return $this->outcome === 'negative';
    }

    /**
     * Check if the interaction has a neutral outcome.
     *
     * @return bool
     */
    public function getIsNeutralAttribute(): bool
    {
        return $this->outcome === 'neutral';
    }

    /**
     * Check if the interaction has a pending outcome.
     *
     * @return bool
     */
    public function getIsPendingAttribute(): bool
    {
        return $this->outcome === 'pending';
    }

    /**
     * Scope a query to only include interactions with a specific type.
     */
    public function scopeWithInteractionType($query, $type)
    {
        return $query->where('interaction_type', $type);
    }

    /**
     * Scope a query to only include interactions with a specific outcome.
     */
    public function scopeWithOutcome($query, $outcome)
    {
        return $query->where('outcome', $outcome);
    }

    /**
     * Scope a query to only include interactions from a specific date.
     */
    public function scopeDate($query, $date)
    {
        return $query->where('interaction_date', $date);
    }

    /**
     * Scope a query to only include interactions from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('interaction_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include interactions related to a specific policy.
     */
    public function scopeForPolicy($query, $policyId)
    {
        return $query->where('policy_id', $policyId);
    }

    /**
     * Scope a query to only include interactions related to a specific claim.
     */
    public function scopeForClaim($query, $claimId)
    {
        return $query->where('claim_id', $claimId);
    }

    /**
     * Scope a query to only include interactions with a specific provider.
     */
    public function scopeWithProvider($query, $providerId)
    {
        return $query->where('provider_id', $providerId);
    }

    /**
     * Scope a query to only include interactions logged by a specific user.
     */
    public function scopeLoggedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
