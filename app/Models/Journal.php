<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Journal extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'reference_number',
        'date',
        'type',
        'source',
        'status',
        'description',
        'total_debit',
        'total_credit',
        'is_balanced',
        'is_recurring',
        'recurrence_pattern',
        'recurrence_end_date',
        'created_by',
        'updated_by',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
        'rejection_reason',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
        'total_debit' => 'decimal:2',
        'total_credit' => 'decimal:2',
        'is_balanced' => 'boolean',
        'is_recurring' => 'boolean',
        'recurrence_end_date' => 'date',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    /**
     * Get the journal entries for this journal.
     */
    public function entries(): HasMany
    {
        return $this->hasMany(JournalEntry::class);
    }

    /**
     * Get the user who created the journal.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the journal.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the user who approved the journal.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the user who rejected the journal.
     */
    public function rejector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    /**
     * Check if the journal is balanced.
     *
     * @return bool
     */
    public function isBalanced(): bool
    {
        return $this->total_debit == $this->total_credit;
    }

    /**
     * Check if the journal is approved.
     *
     * @return bool
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if the journal is rejected.
     *
     * @return bool
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Check if the journal is posted.
     *
     * @return bool
     */
    public function isPosted(): bool
    {
        return $this->status === 'posted';
    }

    /**
     * Check if the journal is a draft.
     *
     * @return bool
     */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * Check if the journal is recurring.
     *
     * @return bool
     */
    public function isRecurring(): bool
    {
        return $this->is_recurring;
    }

    /**
     * Get the debit entries for this journal.
     */
    public function debitEntries()
    {
        return $this->entries()->where('type', 'debit');
    }

    /**
     * Get the credit entries for this journal.
     */
    public function creditEntries()
    {
        return $this->entries()->where('type', 'credit');
    }

    /**
     * Get the total debit amount.
     *
     * @return float
     */
    public function getTotalDebitAmountAttribute(): float
    {
        return $this->debitEntries()->sum('amount');
    }

    /**
     * Get the total credit amount.
     *
     * @return float
     */
    public function getTotalCreditAmountAttribute(): float
    {
        return $this->creditEntries()->sum('amount');
    }

    /**
     * Get the difference between debit and credit.
     *
     * @return float
     */
    public function getDifferenceAttribute(): float
    {
        return abs($this->total_debit_amount - $this->total_credit_amount);
    }

    /**
     * Scope a query to only include journals of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include journals with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include draft journals.
     */
    public function scopeDrafts($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope a query to only include posted journals.
     */
    public function scopePosted($query)
    {
        return $query->where('status', 'posted');
    }

    /**
     * Scope a query to only include approved journals.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include rejected journals.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope a query to only include balanced journals.
     */
    public function scopeBalanced($query)
    {
        return $query->where('is_balanced', true);
    }

    /**
     * Scope a query to only include unbalanced journals.
     */
    public function scopeUnbalanced($query)
    {
        return $query->where('is_balanced', false);
    }

    /**
     * Scope a query to only include recurring journals.
     */
    public function scopeRecurring($query)
    {
        return $query->where('is_recurring', true);
    }

    /**
     * Scope a query to only include non-recurring journals.
     */
    public function scopeNonRecurring($query)
    {
        return $query->where('is_recurring', false);
    }

    /**
     * Scope a query to only include journals created by a specific user.
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    /**
     * Scope a query to only include journals updated by a specific user.
     */
    public function scopeUpdatedBy($query, $userId)
    {
        return $query->where('updated_by', $userId);
    }

    /**
     * Scope a query to only include journals approved by a specific user.
     */
    public function scopeApprovedBy($query, $userId)
    {
        return $query->where('approved_by', $userId);
    }

    /**
     * Scope a query to only include journals rejected by a specific user.
     */
    public function scopeRejectedBy($query, $userId)
    {
        return $query->where('rejected_by', $userId);
    }

    /**
     * Scope a query to only include journals within a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include journals with a specific reference number.
     */
    public function scopeWithReferenceNumber($query, $referenceNumber)
    {
        return $query->where('reference_number', $referenceNumber);
    }

    /**
     * Scope a query to only include journals with a specific source.
     */
    public function scopeWithSource($query, $source)
    {
        return $query->where('source', 'like', "%{$source}%");
    }

    /**
     * Scope a query to only include journals with a specific recurrence pattern.
     */
    public function scopeWithRecurrencePattern($query, $pattern)
    {
        return $query->where('recurrence_pattern', $pattern);
    }

    /**
     * Scope a query to only include journals with a recurrence end date in the future.
     */
    public function scopeWithFutureRecurrence($query)
    {
        return $query->where('recurrence_end_date', '>=', now());
    }

    /**
     * Scope a query to only include journals with a recurrence end date in the past.
     */
    public function scopeWithPastRecurrence($query)
    {
        return $query->where('recurrence_end_date', '<', now());
    }
}
