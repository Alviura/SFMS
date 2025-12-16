<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ledger extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'account_id',
        'date',
        'journal_id',
        'journal_entry_id',
        'reference_number',
        'reference_type',
        'description',
        'debit',
        'credit',
        'balance',
        'is_opening_balance',
        'is_closing_balance',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
        'debit' => 'decimal:2',
        'credit' => 'decimal:2',
        'balance' => 'decimal:2',
        'is_opening_balance' => 'boolean',
        'is_closing_balance' => 'boolean',
    ];

    /**
     * Get the account that owns the ledger entry.
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'account_id');
    }

    /**
     * Get the journal that owns the ledger entry.
     */
    public function journal(): BelongsTo
    {
        return $this->belongsTo(Journal::class);
    }

    /**
     * Get the journal entry that owns the ledger entry.
     */
    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class, 'journal_entry_id');
    }

    /**
     * Get the user who created the ledger entry.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the ledger entry.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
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
     * Get the account type.
     *
     * @return string|null
     */
    public function getAccountTypeAttribute(): ?string
    {
        return $this->account ? $this->account->type : null;
    }

    /**
     * Get the account sub-type.
     *
     * @return string|null
     */
    public function getAccountSubTypeAttribute(): ?string
    {
        return $this->account ? $this->account->sub_type : null;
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
     * Get the formatted debit amount.
     *
     * @return string
     */
    public function getFormattedDebitAttribute(): string
    {
        return number_format($this->debit, 2);
    }

    /**
     * Get the formatted credit amount.
     *
     * @return string
     */
    public function getFormattedCreditAttribute(): string
    {
        return number_format($this->credit, 2);
    }

    /**
     * Get the formatted balance amount.
     *
     * @return string
     */
    public function getFormattedBalanceAttribute(): string
    {
        return number_format($this->balance, 2);
    }

    /**
     * Get the net amount (debit - credit).
     *
     * @return float
     */
    public function getNetAmountAttribute(): float
    {
        return $this->debit - $this->credit;
    }

    /**
     * Get the formatted net amount.
     *
     * @return string
     */
    public function getFormattedNetAmountAttribute(): string
    {
        $netAmount = $this->net_amount;
        return $netAmount >= 0 ? number_format($netAmount, 2) : '(' . number_format(abs($netAmount), 2) . ')';
    }

    /**
     * Check if the ledger entry has a debit amount.
     *
     * @return bool
     */
    public function getHasDebitAttribute(): bool
    {
        return $this->debit > 0;
    }

    /**
     * Check if the ledger entry has a credit amount.
     *
     * @return bool
     */
    public function getHasCreditAttribute(): bool
    {
        return $this->credit > 0;
    }

    /**
     * Check if the ledger entry is an opening balance.
     *
     * @return bool
     */
    public function getIsOpeningBalanceAttribute(): bool
    {
        return $this->is_opening_balance;
    }

    /**
     * Check if the ledger entry is a closing balance.
     *
     * @return bool
     */
    public function getIsClosingBalanceAttribute(): bool
    {
        return $this->is_closing_balance;
    }

    /**
     * Scope a query to only include ledger entries for a specific account.
     */
    public function scopeForAccount($query, $accountId)
    {
        return $query->where('account_id', $accountId);
    }

    /**
     * Scope a query to only include ledger entries for a specific journal.
     */
    public function scopeForJournal($query, $journalId)
    {
        return $query->where('journal_id', $journalId);
    }

    /**
     * Scope a query to only include ledger entries for a specific journal entry.
     */
    public function scopeForJournalEntry($query, $journalEntryId)
    {
        return $query->where('journal_entry_id', $journalEntryId);
    }

    /**
     * Scope a query to only include ledger entries with a specific reference number.
     */
    public function scopeWithReferenceNumber($query, $referenceNumber)
    {
        return $query->where('reference_number', $referenceNumber);
    }

    /**
     * Scope a query to only include ledger entries with a specific reference type.
     */
    public function scopeWithReferenceType($query, $referenceType)
    {
        return $query->where('reference_type', $referenceType);
    }

    /**
     * Scope a query to only include ledger entries with a debit amount.
     */
    public function scopeWithDebit($query)
    {
        return $query->where('debit', '>', 0);
    }

    /**
     * Scope a query to only include ledger entries with a credit amount.
     */
    public function scopeWithCredit($query)
    {
        return $query->where('credit', '>', 0);
    }

    /**
     * Scope a query to only include ledger entries with a positive balance.
     */
    public function scopeWithPositiveBalance($query)
    {
        return $query->where('balance', '>', 0);
    }

    /**
     * Scope a query to only include ledger entries with a negative balance.
     */
    public function scopeWithNegativeBalance($query)
    {
        return $query->where('balance', '<', 0);
    }

    /**
     * Scope a query to only include ledger entries with a zero balance.
     */
    public function scopeWithZeroBalance($query)
    {
        return $query->where('balance', 0);
    }

    /**
     * Scope a query to only include opening balance ledger entries.
     */
    public function scopeOpeningBalances($query)
    {
        return $query->where('is_opening_balance', true);
    }

    /**
     * Scope a query to only include closing balance ledger entries.
     */
    public function scopeClosingBalances($query)
    {
        return $query->where('is_closing_balance', true);
    }

    /**
     * Scope a query to only include ledger entries within a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include ledger entries for accounts of a specific type.
     */
    public function scopeWithAccountType($query, $type)
    {
        return $query->whereHas('account', function ($q) use ($type) {
            $q->where('type', $type);
        });
    }

    /**
     * Scope a query to only include ledger entries for accounts of a specific sub-type.
     */
    public function scopeWithAccountSubType($query, $subType)
    {
        return $query->whereHas('account', function ($q) use ($subType) {
            $q->where('sub_type', $subType);
        });
    }

    /**
     * Scope a query to only include ledger entries created by a specific user.
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    /**
     * Scope a query to only include ledger entries updated by a specific user.
     */
    public function scopeUpdatedBy($query, $userId)
    {
        return $query->where('updated_by', $userId);
    }
}
