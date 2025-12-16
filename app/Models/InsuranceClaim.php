<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class InsuranceClaim extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'policy_id',
        'provider_id',
        'cow_id',
        'user_id',
        'employee_id',
        'claim_number',
        'claim_type',
        'incident_description',
        'incident_date',
        'status',
        'claimed_amount',
        'settlement_amount',
        'settlement_date',
        'vet_certificate_path',
        'post_mortem_report_path',
        'police_report_path',
        'images_path',
        'insurer_remarks',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'incident_date' => 'date',
        'settlement_date' => 'date',
        'claimed_amount' => 'decimal:2',
        'settlement_amount' => 'decimal:2',
    ];

    /**
     * Get the policy that the claim is for.
     */
    public function policy(): BelongsTo
    {
        return $this->belongsTo(InsurancePolicy::class, 'policy_id');
    }

    /**
     * Get the provider that the claim is filed with.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(InsuranceProvider::class, 'provider_id');
    }

    /**
     * Get the cow that the claim is for.
     */
    public function cow(): BelongsTo
    {
        return $this->belongsTo(Cow::class);
    }

    /**
     * Get the user that filed the claim.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the employee assigned to handle the claim.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Check if the claim is settled.
     *
     * @return bool
     */
    public function getIsSettledAttribute(): bool
    {
        return $this->status === 'settled';
    }

    /**
     * Check if the claim is rejected.
     *
     * @return bool
     */
    public function getIsRejectedAttribute(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Check if the claim is approved.
     *
     * @return bool
     */
    public function getIsApprovedAttribute(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if the claim is under review.
     *
     * @return bool
     */
    public function getIsUnderReviewAttribute(): bool
    {
        return $this->status === 'under_review';
    }

    /**
     * Check if the claim is filed.
     *
     * @return bool
     */
    public function getIsFiledAttribute(): bool
    {
        return $this->status === 'filed';
    }

    /**
     * Check if the claim is in draft.
     *
     * @return bool
     */
    public function getIsDraftAttribute(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * Get the settlement ratio (settlement amount / claimed amount).
     *
     * @return float|null
     */
    public function getSettlementRatioAttribute(): ?float
    {
        if (!$this->settlement_amount || !$this->claimed_amount) {
            return null;
        }
        return $this->settlement_amount / $this->claimed_amount;
    }

    /**
     * Get the days since incident.
     *
     * @return int
     */
    public function getDaysSinceIncidentAttribute(): int
    {
        return $this->incident_date->diffInDays(now());
    }

    /**
     * Get the days since settlement.
     *
     * @return int|null
     */
    public function getDaysSinceSettlementAttribute(): ?int
    {
        if (!$this->settlement_date) {
            return null;
        }
        return $this->settlement_date->diffInDays(now());
    }

    /**
     * Scope a query to only include claims with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include claims with a specific claim type.
     */
    public function scopeWithClaimType($query, $type)
    {
        return $query->where('claim_type', $type);
    }

    /**
     * Scope a query to only include claims from a specific date.
     */
    public function scopeIncidentDate($query, $date)
    {
        return $query->where('incident_date', $date);
    }

    /**
     * Scope a query to only include claims from a date range.
     */
    public function scopeIncidentDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('incident_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include settled claims.
     */
    public function scopeSettled($query)
    {
        return $query->where('status', 'settled');
    }

    /**
     * Scope a query to only include rejected claims.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope a query to only include approved claims.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include claims under review.
     */
    public function scopeUnderReview($query)
    {
        return $query->where('status', 'under_review');
    }

    /**
     * Scope a query to only include filed claims.
     */
    public function scopeFiled($query)
    {
        return $query->where('status', 'filed');
    }

    /**
     * Scope a query to only include draft claims.
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope a query to only include claims assigned to a specific employee.
     */
    public function scopeAssignedTo($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }
}
