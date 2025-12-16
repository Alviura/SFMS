<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class JournalEntry extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'journal_id',
        'account_id',
        'type',
        'amount',
        'description',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Get the journal that owns the entry.
     */
    public function journal(): BelongsTo
    {
        return $this->belongsTo(Journal::class);
    }

    /**
     * Get the account that owns the entry.
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'account_id');
    }

    /**
     * Get the user who created the entry.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the entry.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Check if the entry is a debit.
     *
     * @return bool
     */
    public function isDebit(): bool
    {
        return $this->type === 'debit';
    }

    /**
     * Check if the entry is a credit.
     *
     * @return bool
     */
    public function isCredit(): bool
    {
        return $this->type === 'credit';
    }

    /**
     * Get the formatted amount with the appropriate sign.
     *
     * @return string
     */
    public function getFormattedAmountAttribute(): string
    {
        return $this->isDebit() ? number_format($this->amount, 2) : '(' . number_format($this->amount, 2) . ')';
    }

    /**
     * Get the account name.
     *
     * @return string|null
     */
    public function getAccountNameAttribute(): ?string
    {
        return $this->account ? $this->account->name : null;
    }

    /**
     * Get the account code.
     *
     * @return string|null
     */
    public function getAccountCodeAttribute(): ?string
    {
        return $this->account ? $this->account->account_code : null;
    }

    /**
     * Get the account full name (code - name).
     *
     * @return string|null
     */
    public function getAccountFullNameAttribute(): ?string
    {
        return $this->account ? $this->account->full_name : null;
    }

    /**
     * Get the journal reference number.
     *
     * @return string|null
     */
    public function getJournalReferenceNumberAttribute(): ?string
    {
        return $this->journal ? $this->journal->reference_number : null;
    }

    /**
     * Get the journal date.
     *
     * @return \Illuminate\Support\Carbon|null
     */
    public function getJournalDateAttribute()
    {
        return $this->journal ? $this->journal->date : null;
    }

    /**
     * Get the journal type.
     *
     * @return string|null
     */
    public function getJournalTypeAttribute(): ?string
    {
        return $this->journal ? $this->journal->type : null;
    }

    /**
     * Get the journal status.
     *
     * @return string|null
     */
    public function getJournalStatusAttribute(): ?string
    {
        return $this->journal ? $this->journal->status : null;
    }

    /**
     * Scope a query to only include debit entries.
     */
    public function scopeDebits($query)
    {
        return $query->where('type', 'debit');
    }

    /**
     * Scope a query to only include credit entries.
     */
    public function scopeCredits($query)
    {
        return $query->where('type', 'credit');
    }

    /**
     * Scope a query to only include entries for a specific journal.
     */
    public function scopeForJournal($query, $journalId)
    {
        return $query->where('journal_id', $journalId);
    }

    /**
     * Scope a query to only include entries for a specific account.
     */
    public function scopeForAccount($query, $accountId)
    {
        return $query->where('account_id', $accountId);
    }

    /**
     * Scope a query to only include entries with a specific amount.
     */
    public function scopeWithAmount($query, $amount)
    {
        return $query->where('amount', $amount);
    }

    /**
     * Scope a query to only include entries with an amount greater than a specific value.
     */
    public function scopeWithAmountGreaterThan($query, $amount)
    {
        return $query->where('amount', '>', $amount);
    }

    /**
     * Scope a query to only include entries with an amount less than a specific value.
     */
    public function scopeWithAmountLessThan($query, $amount)
    {
        return $query->where('amount', '<', $amount);
    }

    /**
     * Scope a query to only include entries with an amount between two values.
     */
    public function scopeWithAmountBetween($query, $min, $max)
    {
        return $query->whereBetween('amount', [$min, $max]);
    }

    /**
     * Scope a query to only include entries created by a specific user.
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    /**
     * Scope a query to only include entries updated by a specific user.
     */
    public function scopeUpdatedBy($query, $userId)
    {
        return $query->where('updated_by', $userId);
    }

    /**
     * Scope a query to only include entries for journals with a specific status.
     */
    public function scopeWithJournalStatus($query, $status)
    {
        return $query->whereHas('journal', function ($q) use ($status) {
            $q->where('status', $status);
        });
    }

    /**
     * Scope a query to only include entries for journals with a specific type.
     */
    public function scopeWithJournalType($query, $type)
    {
        return $query->whereHas('journal', function ($q) use ($type) {
            $q->where('type', $type);
        });
    }

    /**
     * Scope a query to only include entries for journals within a date range.
     */
    public function scopeWithJournalDateRange($query, $startDate, $endDate)
    {
        return $query->whereHas('journal', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('date', [$startDate, $endDate]);
        });
    }

    /**
     * Scope a query to only include entries for accounts of a specific type.
     */
    public function scopeWithAccountType($query, $type)
    {
        return $query->whereHas('account', function ($q) use ($type) {
            $q->where('type', $type);
        });
    }

    /**
     * Scope a query to only include entries for accounts of a specific sub-type.
     */
    public function scopeWithAccountSubType($query, $subType)
    {
        return $query->whereHas('account', function ($q) use ($subType) {
            $q->where('sub_type', $subType);
        });
    }
}
