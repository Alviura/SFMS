<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetItem extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'budget_id',
        'account_id',
        'type',
        'name',
        'description',
        'amount',
        'actual_amount',
        'variance',
        'variance_percentage',
        'monthly_distribution',
        'priority',
        'notes',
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
        'actual_amount' => 'decimal:2',
        'variance' => 'decimal:2',
        'variance_percentage' => 'decimal:2',
        'monthly_distribution' => 'array',
    ];

    /**
     * Get the budget that owns the budget item.
     */
    public function budget(): BelongsTo
    {
        return $this->belongsTo(Budget::class);
    }

    /**
     * Get the account that owns the budget item.
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'account_id');
    }

    /**
     * Get the user who created the budget item.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the budget item.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Check if the budget item is an income.
     *
     * @return bool
     */
    public function isIncome(): bool
    {
        return $this->type === 'income';
    }

    /**
     * Check if the budget item is an expense.
     *
     * @return bool
     */
    public function isExpense(): bool
    {
        return $this->type === 'expense';
    }

    /**
     * Get the formatted amount.
     *
     * @return string
     */
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount, 2);
    }

    /**
     * Get the formatted actual amount.
     *
     * @return string
     */
    public function getFormattedActualAmountAttribute(): string
    {
        return number_format($this->actual_amount, 2);
    }

    /**
     * Get the formatted variance.
     *
     * @return string
     */
    public function getFormattedVarianceAttribute(): string
    {
        return number_format($this->variance, 2);
    }

    /**
     * Get the formatted variance percentage.
     *
     * @return string
     */
    public function getFormattedVariancePercentageAttribute(): string
    {
        return number_format($this->variance_percentage, 2) . '%';
    }

    /**
     * Get the budget name.
     *
     * @return string|null
     */
    public function getBudgetNameAttribute(): ?string
    {
        return $this->budget ? $this->budget->name : null;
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
     * Get the account type.
     *
     * @return string|null
     */
    public function getAccountTypeAttribute(): ?string
    {
        return $this->account ? $this->account->type : null;
    }

    /**
     * Get the monthly amount for a specific month.
     *
     * @param int $month Month number (1-12)
     * @return float
     */
    public function getMonthlyAmount(int $month): float
    {
        if ($month < 1 || $month > 12) {
            return 0;
        }

        $monthKey = 'month_' . $month;
        $distribution = $this->monthly_distribution;

        if (is_array($distribution) && isset($distribution[$monthKey])) {
            return (float) $distribution[$monthKey];
        }

        // If no monthly distribution is set, divide the amount equally
        return $this->amount / 12;
    }

    /**
     * Get the monthly actual amount for a specific month.
     *
     * @param int $month Month number (1-12)
     * @return float
     */
    public function getMonthlyActualAmount(int $month): float
    {
        if ($month < 1 || $month > 12) {
            return 0;
        }

        $monthKey = 'month_' . $month;
        $distribution = $this->monthly_distribution;

        if (is_array($distribution) && isset($distribution[$monthKey . '_actual'])) {
            return (float) $distribution[$monthKey . '_actual'];
        }

        return 0;
    }

    /**
     * Get the monthly variance for a specific month.
     *
     * @param int $month Month number (1-12)
     * @return float
     */
    public function getMonthlyVariance(int $month): float
    {
        return $this->getMonthlyActualAmount($month) - $this->getMonthlyAmount($month);
    }

    /**
     * Get the monthly variance percentage for a specific month.
     *
     * @param int $month Month number (1-12)
     * @return float
     */
    public function getMonthlyVariancePercentage(int $month): float
    {
        $budgeted = $this->getMonthlyAmount($month);
        if ($budgeted == 0) {
            return 0;
        }

        return ($this->getMonthlyVariance($month) / $budgeted) * 100;
    }

    /**
     * Get the formatted monthly amount for a specific month.
     *
     * @param int $month Month number (1-12)
     * @return string
     */
    public function getFormattedMonthlyAmount(int $month): string
    {
        return number_format($this->getMonthlyAmount($month), 2);
    }

    /**
     * Get the formatted monthly actual amount for a specific month.
     *
     * @param int $month Month number (1-12)
     * @return string
     */
    public function getFormattedMonthlyActualAmount(int $month): string
    {
        return number_format($this->getMonthlyActualAmount($month), 2);
    }

    /**
     * Get the formatted monthly variance for a specific month.
     *
     * @param int $month Month number (1-12)
     * @return string
     */
    public function getFormattedMonthlyVariance(int $month): string
    {
        return number_format($this->getMonthlyVariance($month), 2);
    }

    /**
     * Get the formatted monthly variance percentage for a specific month.
     *
     * @param int $month Month number (1-12)
     * @return string
     */
    public function getFormattedMonthlyVariancePercentage(int $month): string
    {
        return number_format($this->getMonthlyVariancePercentage($month), 2) . '%';
    }

    /**
     * Check if the budget item is over budget.
     *
     * @return bool
     */
    public function isOverBudget(): bool
    {
        if ($this->isIncome()) {
            return $this->actual_amount < $this->amount;
        }

        return $this->actual_amount > $this->amount;
    }

    /**
     * Check if the budget item is under budget.
     *
     * @return bool
     */
    public function isUnderBudget(): bool
    {
        if ($this->isIncome()) {
            return $this->actual_amount > $this->amount;
        }

        return $this->actual_amount < $this->amount;
    }

    /**
     * Check if the budget item is on budget.
     *
     * @return bool
     */
    public function isOnBudget(): bool
    {
        return $this->actual_amount == $this->amount;
    }

    /**
     * Get the budget status.
     *
     * @return string
     */
    public function getBudgetStatusAttribute(): string
    {
        if ($this->isOverBudget()) {
            return 'Over Budget';
        }

        if ($this->isUnderBudget()) {
            return 'Under Budget';
        }

        return 'On Budget';
    }

    /**
     * Get the budget status color.
     *
     * @return string
     */
    public function getBudgetStatusColorAttribute(): string
    {
        if ($this->isOverBudget()) {
            return $this->isIncome() ? 'danger' : 'danger';
        }

        if ($this->isUnderBudget()) {
            return $this->isIncome() ? 'success' : 'success';
        }

        return 'primary';
    }

    /**
     * Scope a query to only include budget items of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include income budget items.
     */
    public function scopeIncome($query)
    {
        return $query->where('type', 'income');
    }

    /**
     * Scope a query to only include expense budget items.
     */
    public function scopeExpense($query)
    {
        return $query->where('type', 'expense');
    }

    /**
     * Scope a query to only include budget items for a specific budget.
     */
    public function scopeForBudget($query, $budgetId)
    {
        return $query->where('budget_id', $budgetId);
    }

    /**
     * Scope a query to only include budget items for a specific account.
     */
    public function scopeForAccount($query, $accountId)
    {
        return $query->where('account_id', $accountId);
    }

    /**
     * Scope a query to only include budget items with an amount greater than a specific value.
     */
    public function scopeWithAmountGreaterThan($query, $amount)
    {
        return $query->where('amount', '>', $amount);
    }

    /**
     * Scope a query to only include budget items with an amount less than a specific value.
     */
    public function scopeWithAmountLessThan($query, $amount)
    {
        return $query->where('amount', '<', $amount);
    }

    /**
     * Scope a query to only include budget items with an amount between two values.
     */
    public function scopeWithAmountBetween($query, $min, $max)
    {
        return $query->whereBetween('amount', [$min, $max]);
    }

    /**
     * Scope a query to only include budget items with an actual amount greater than a specific value.
     */
    public function scopeWithActualAmountGreaterThan($query, $amount)
    {
        return $query->where('actual_amount', '>', $amount);
    }

    /**
     * Scope a query to only include budget items with an actual amount less than a specific value.
     */
    public function scopeWithActualAmountLessThan($query, $amount)
    {
        return $query->where('actual_amount', '<', $amount);
    }

    /**
     * Scope a query to only include budget items with an actual amount between two values.
     */
    public function scopeWithActualAmountBetween($query, $min, $max)
    {
        return $query->whereBetween('actual_amount', [$min, $max]);
    }

    /**
     * Scope a query to only include budget items with a variance greater than a specific value.
     */
    public function scopeWithVarianceGreaterThan($query, $variance)
    {
        return $query->where('variance', '>', $variance);
    }

    /**
     * Scope a query to only include budget items with a variance less than a specific value.
     */
    public function scopeWithVarianceLessThan($query, $variance)
    {
        return $query->where('variance', '<', $variance);
    }

    /**
     * Scope a query to only include budget items with a variance between two values.
     */
    public function scopeWithVarianceBetween($query, $min, $max)
    {
        return $query->whereBetween('variance', [$min, $max]);
    }

    /**
     * Scope a query to only include budget items with a variance percentage greater than a specific value.
     */
    public function scopeWithVariancePercentageGreaterThan($query, $percentage)
    {
        return $query->where('variance_percentage', '>', $percentage);
    }

    /**
     * Scope a query to only include budget items with a variance percentage less than a specific value.
     */
    public function scopeWithVariancePercentageLessThan($query, $percentage)
    {
        return $query->where('variance_percentage', '<', $percentage);
    }

    /**
     * Scope a query to only include budget items with a variance percentage between two values.
     */
    public function scopeWithVariancePercentageBetween($query, $min, $max)
    {
        return $query->whereBetween('variance_percentage', [$min, $max]);
    }

    /**
     * Scope a query to only include budget items that are over budget.
     */
    public function scopeOverBudget($query)
    {
        return $query->where(function ($q) {
            $q->where(function ($q) {
                $q->where('type', 'income')
                    ->whereRaw('actual_amount < amount');
            })->orWhere(function ($q) {
                $q->where('type', 'expense')
                    ->whereRaw('actual_amount > amount');
            });
        });
    }

    /**
     * Scope a query to only include budget items that are under budget.
     */
    public function scopeUnderBudget($query)
    {
        return $query->where(function ($q) {
            $q->where(function ($q) {
                $q->where('type', 'income')
                    ->whereRaw('actual_amount > amount');
            })->orWhere(function ($q) {
                $q->where('type', 'expense')
                    ->whereRaw('actual_amount < amount');
            });
        });
    }

    /**
     * Scope a query to only include budget items that are on budget.
     */
    public function scopeOnBudget($query)
    {
        return $query->whereRaw('actual_amount = amount');
    }

    /**
     * Scope a query to only include budget items created by a specific user.
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    /**
     * Scope a query to only include budget items updated by a specific user.
     */
    public function scopeUpdatedBy($query, $userId)
    {
        return $query->where('updated_by', $userId);
    }

    /**
     * Scope a query to only include budget items for budgets with a specific status.
     */
    public function scopeForBudgetStatus($query, $status)
    {
        return $query->whereHas('budget', function ($q) use ($status) {
            $q->where('status', $status);
        });
    }

    /**
     * Scope a query to only include budget items for active budgets.
     */
    public function scopeForActiveBudgets($query)
    {
        return $query->whereHas('budget', function ($q) {
            $q->where('status', 'active');
        });
    }

    /**
     * Scope a query to only include budget items for inactive budgets.
     */
    public function scopeForInactiveBudgets($query)
    {
        return $query->whereHas('budget', function ($q) {
            $q->where('status', 'inactive');
        });
    }

    /**
     * Scope a query to only include budget items for budgets with a specific period.
     */
    public function scopeForBudgetPeriod($query, $period)
    {
        return $query->whereHas('budget', function ($q) use ($period) {
            $q->where('period', $period);
        });
    }

    /**
     * Scope a query to only include budget items for budgets with a specific year.
     */
    public function scopeForBudgetYear($query, $year)
    {
        return $query->whereHas('budget', function ($q) use ($year) {
            $q->where('year', $year);
        });
    }

    /**
     * Scope a query to only include budget items for budgets with a specific month.
     */
    public function scopeForBudgetMonth($query, $month)
    {
        return $query->whereHas('budget', function ($q) use ($month) {
            $q->where('month', $month);
        });
    }

    /**
     * Scope a query to only include budget items for budgets with a specific quarter.
     */
    public function scopeForBudgetQuarter($query, $quarter)
    {
        return $query->whereHas('budget', function ($q) use ($quarter) {
            $q->where('quarter', $quarter);
        });
    }

    /**
     * Scope a query to only include budget items for budgets with a specific department.
     */
    public function scopeForBudgetDepartment($query, $department)
    {
        return $query->whereHas('budget', function ($q) use ($department) {
            $q->where('department', $department);
        });
    }
}
