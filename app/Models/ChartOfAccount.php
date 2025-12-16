<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChartOfAccount extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'chart_of_accounts';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'account_code',
        'name',
        'type',
        'sub_type',
        'parent_id',
        'description',
        'is_active',
        'is_system',
        'opening_balance',
        'current_balance',
        'is_bank_reconciliation',
        'bank_account_number',
        'bank_name',
        'bank_branch',
        'bank_account_type',
        'tax_code',
        'tax_rate',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'is_system' => 'boolean',
        'opening_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'is_bank_reconciliation' => 'boolean',
        'tax_rate' => 'decimal:2',
    ];

    /**
     * Get the parent account.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id');
    }

    /**
     * Get the child accounts.
     */
    public function children(): HasMany
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id');
    }

    /**
     * Get the user who created the account.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the account.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the journal entries for this account.
     */
    public function journalEntries(): HasMany
    {
        return $this->hasMany(JournalEntry::class, 'account_id');
    }

    /**
     * Get all transactions for this account.
     */
    public function transactions()
    {
        return $this->journalEntries();
    }

    /**
     * Get the debit transactions for this account.
     */
    public function debits()
    {
        return $this->journalEntries()->where('type', 'debit');
    }

    /**
     * Get the credit transactions for this account.
     */
    public function credits()
    {
        return $this->journalEntries()->where('type', 'credit');
    }

    /**
     * Get the total debits for this account.
     *
     * @return float
     */
    public function getTotalDebitsAttribute(): float
    {
        return $this->debits()->sum('amount');
    }

    /**
     * Get the total credits for this account.
     *
     * @return float
     */
    public function getTotalCreditsAttribute(): float
    {
        return $this->credits()->sum('amount');
    }

    /**
     * Get the balance of the account.
     *
     * @return float
     */
    public function getBalanceAttribute(): float
    {
        $balance = $this->opening_balance;

        if ($this->type === 'asset' || $this->type === 'expense') {
            $balance += $this->total_debits - $this->total_credits;
        } else {
            $balance += $this->total_credits - $this->total_debits;
        }

        return $balance;
    }

    /**
     * Check if the account is a bank account.
     *
     * @return bool
     */
    public function getIsBankAccountAttribute(): bool
    {
        return $this->sub_type === 'bank';
    }

    /**
     * Check if the account is a cash account.
     *
     * @return bool
     */
    public function getIsCashAccountAttribute(): bool
    {
        return $this->sub_type === 'cash';
    }

    /**
     * Check if the account is an asset.
     *
     * @return bool
     */
    public function getIsAssetAttribute(): bool
    {
        return $this->type === 'asset';
    }

    /**
     * Check if the account is a liability.
     *
     * @return bool
     */
    public function getIsLiabilityAttribute(): bool
    {
        return $this->type === 'liability';
    }

    /**
     * Check if the account is equity.
     *
     * @return bool
     */
    public function getIsEquityAttribute(): bool
    {
        return $this->type === 'equity';
    }

    /**
     * Check if the account is income.
     *
     * @return bool
     */
    public function getIsIncomeAttribute(): bool
    {
        return $this->type === 'income';
    }

    /**
     * Check if the account is an expense.
     *
     * @return bool
     */
    public function getIsExpenseAttribute(): bool
    {
        return $this->type === 'expense';
    }

    /**
     * Check if the account is a parent account.
     *
     * @return bool
     */
    public function getIsParentAttribute(): bool
    {
        return $this->children()->count() > 0;
    }

    /**
     * Check if the account is a child account.
     *
     * @return bool
     */
    public function getIsChildAttribute(): bool
    {
        return $this->parent_id !== null;
    }

    /**
     * Get the full account name including the account code.
     *
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->account_code} - {$this->name}";
    }

    /**
     * Get the account path (parent > child > grandchild).
     *
     * @return string
     */
    public function getAccountPathAttribute(): string
    {
        $path = $this->name;
        $parent = $this->parent;

        while ($parent) {
            $path = $parent->name . ' > ' . $path;
            $parent = $parent->parent;
        }

        return $path;
    }

    /**
     * Scope a query to only include active accounts.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive accounts.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope a query to only include system accounts.
     */
    public function scopeSystem($query)
    {
        return $query->where('is_system', true);
    }

    /**
     * Scope a query to only include non-system accounts.
     */
    public function scopeNonSystem($query)
    {
        return $query->where('is_system', false);
    }

    /**
     * Scope a query to only include parent accounts.
     */
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope a query to only include child accounts.
     */
    public function scopeChildren($query)
    {
        return $query->whereNotNull('parent_id');
    }

    /**
     * Scope a query to only include accounts of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include accounts of a specific sub-type.
     */
    public function scopeOfSubType($query, $subType)
    {
        return $query->where('sub_type', $subType);
    }

    /**
     * Scope a query to only include asset accounts.
     */
    public function scopeAssets($query)
    {
        return $query->where('type', 'asset');
    }

    /**
     * Scope a query to only include liability accounts.
     */
    public function scopeLiabilities($query)
    {
        return $query->where('type', 'liability');
    }

    /**
     * Scope a query to only include equity accounts.
     */
    public function scopeEquity($query)
    {
        return $query->where('type', 'equity');
    }

    /**
     * Scope a query to only include income accounts.
     */
    public function scopeIncome($query)
    {
        return $query->where('type', 'income');
    }

    /**
     * Scope a query to only include expense accounts.
     */
    public function scopeExpenses($query)
    {
        return $query->where('type', 'expense');
    }

    /**
     * Scope a query to only include bank accounts.
     */
    public function scopeBankAccounts($query)
    {
        return $query->where('sub_type', 'bank');
    }

    /**
     * Scope a query to only include cash accounts.
     */
    public function scopeCashAccounts($query)
    {
        return $query->where('sub_type', 'cash');
    }

    /**
     * Scope a query to only include accounts that require bank reconciliation.
     */
    public function scopeRequiresBankReconciliation($query)
    {
        return $query->where('is_bank_reconciliation', true);
    }

    /**
     * Scope a query to only include accounts with a specific tax code.
     */
    public function scopeWithTaxCode($query, $taxCode)
    {
        return $query->where('tax_code', $taxCode);
    }

    /**
     * Scope a query to only include accounts with a specific tax rate.
     */
    public function scopeWithTaxRate($query, $taxRate)
    {
        return $query->where('tax_rate', $taxRate);
    }

    /**
     * Scope a query to only include accounts with a positive balance.
     */
    public function scopeWithPositiveBalance($query)
    {
        return $query->where('current_balance', '>', 0);
    }

    /**
     * Scope a query to only include accounts with a negative balance.
     */
    public function scopeWithNegativeBalance($query)
    {
        return $query->where('current_balance', '<', 0);
    }

    /**
     * Scope a query to only include accounts with a zero balance.
     */
    public function scopeWithZeroBalance($query)
    {
        return $query->where('current_balance', 0);
    }

    /**
     * Scope a query to only include accounts with a non-zero balance.
     */
    public function scopeWithNonZeroBalance($query)
    {
        return $query->where('current_balance', '!=', 0);
    }

    /**
     * Scope a query to only include accounts created by a specific user.
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    /**
     * Scope a query to only include accounts updated by a specific user.
     */
    public function scopeUpdatedBy($query, $userId)
    {
        return $query->where('updated_by', $userId);
    }
}
