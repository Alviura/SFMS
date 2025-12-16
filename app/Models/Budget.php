<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Budget extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'period',
        'year',
        'month',
        'quarter',
        'start_date',
        'end_date',
        'department',
        'status',
        'total_income',
        'total_expense',
        'net_amount',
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
        'start_date' => 'date',
        'end_date' => 'date',
        'total_income' => 'decimal:2',
        'total_expense' => 'decimal:2',
        'net_amount' => 'decimal:2',
    ];

    /**
     * Get the budget items for the budget.
     */
    public function budgetItems(): HasMany
    {
        return $this->hasMany(BudgetItem::class);
    }

    /**
     * Get the income budget items for the budget.
     */
    public function incomeItems(): HasMany
    {
        return $this->hasMany(BudgetItem::class)->where('type', 'income');
    }

    /**
     * Get the expense budget items for the budget.
     */
    public function expenseItems(): HasMany
    {
        return $this->hasMany(BudgetItem::class)->where('type', 'expense');
    }

    /**
     * Get the user who created the budget.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the budget.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Check if the budget is active.
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if the budget is inactive.
     *
     * @return bool
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    /**
     * Check if the budget is for a year.
     *
     * @return bool
     */
    public function isYearly(): bool
    {
        return $this->period === 'yearly';
    }

    /**
     * Check if the budget is for a quarter.
     *
     * @return bool
     */
    public function isQuarterly(): bool
    {
        return $this->period === 'quarterly';
    }

    /**
     * Check if the budget is for a month.
     *
     * @return bool
     */
    public function isMonthly(): bool
    {
        return $this->period === 'monthly';
    }

    /**
     * Check if the budget is for a custom period.
     *
     * @return bool
     */
    public function isCustom(): bool
    {
        return $this->period === 'custom';
    }

    /**
     * Get the formatted start date.
     *
     * @return string
     */
    public function getFormattedStartDateAttribute(): string
    {
        return $this->start_date->format('Y-m-d');
    }

    /**
     * Get the formatted end date.
     *
     * @return string
     */
    public function getFormattedEndDateAttribute(): string
    {
        return $this->end_date->format('Y-m-d');
    }

    /**
     * Get the formatted total income.
     *
     * @return string
     */
    public function getFormattedTotalIncomeAttribute(): string
    {
        return number_format($this->total_income, 2);
    }

    /**
     * Get the formatted total expense.
     *
     * @return string
     */
    public function getFormattedTotalExpenseAttribute(): string
    {
        return number_format($this->total_expense, 2);
    }

    /**
     * Get the formatted net amount.
     *
     * @return string
     */
    public function getFormattedNetAmountAttribute(): string
    {
        return number_format($this->net_amount, 2);
    }

    /**
     * Get the total actual income.
     *
     * @return float
     */
    public function getTotalActualIncomeAttribute(): float
    {
        return $this->incomeItems()->sum('actual_amount');
    }

    /**
     * Get the formatted total actual income.
     *
     * @return string
     */
    public function getFormattedTotalActualIncomeAttribute(): string
    {
        return number_format($this->total_actual_income, 2);
    }

    /**
     * Get the total actual expense.
     *
     * @return float
     */
    public function getTotalActualExpenseAttribute(): float
    {
        return $this->expenseItems()->sum('actual_amount');
    }

    /**
     * Get the formatted total actual expense.
     *
     * @return string
     */
    public function getFormattedTotalActualExpenseAttribute(): string
    {
        return number_format($this->total_actual_expense, 2);
    }

    /**
     * Get the actual net amount.
     *
     * @return float
     */
    public function getActualNetAmountAttribute(): float
    {
        return $this->total_actual_income - $this->total_actual_expense;
    }

    /**
     * Get the formatted actual net amount.
     *
     * @return string
     */
    public function getFormattedActualNetAmountAttribute(): string
    {
        return number_format($this->actual_net_amount, 2);
    }

    /**
     * Get the income variance.
     *
     * @return float
     */
    public function getIncomeVarianceAttribute(): float
    {
        return $this->total_actual_income - $this->total_income;
    }

    /**
     * Get the formatted income variance.
     *
     * @return string
     */
    public function getFormattedIncomeVarianceAttribute(): string
    {
        return number_format($this->income_variance, 2);
    }

    /**
     * Get the income variance percentage.
     *
     * @return float
     */
    public function getIncomeVariancePercentageAttribute(): float
    {
        return $this->total_income > 0 ? ($this->income_variance / $this->total_income) * 100 : 0;
    }

    /**
     * Get the formatted income variance percentage.
     *
     * @return string
     */
    public function getFormattedIncomeVariancePercentageAttribute(): string
    {
        return number_format($this->income_variance_percentage, 2) . '%';
    }

    /**
     * Get the expense variance.
     *
     * @return float
     */
    public function getExpenseVarianceAttribute(): float
    {
        return $this->total_actual_expense - $this->total_expense;
    }

    /**
     * Get the formatted expense variance.
     *
     * @return string
     */
    public function getFormattedExpenseVarianceAttribute(): string
    {
        return number_format($this->expense_variance, 2);
    }

    /**
     * Get the expense variance percentage.
     *
     * @return float
     */
    public function getExpenseVariancePercentageAttribute(): float
    {
        return $this->total_expense > 0 ? ($this->expense_variance / $this->total_expense) * 100 : 0;
    }

    /**
     * Get the formatted expense variance percentage.
     *
     * @return string
     */
    public function getFormattedExpenseVariancePercentageAttribute(): string
    {
        return number_format($this->expense_variance_percentage, 2) . '%';
    }

    /**
     * Get the net variance.
     *
     * @return float
     */
    public function getNetVarianceAttribute(): float
    {
        return $this->actual_net_amount - $this->net_amount;
    }

    /**
     * Get the formatted net variance.
     *
     * @return string
     */
    public function getFormattedNetVarianceAttribute(): string
    {
        return number_format($this->net_variance, 2);
    }

    /**
     * Get the net variance percentage.
     *
     * @return float
     */
    public function getNetVariancePercentageAttribute(): float
    {
        return $this->net_amount != 0 ? ($this->net_variance / abs($this->net_amount)) * 100 : 0;
    }

    /**
     * Get the formatted net variance percentage.
     *
     * @return string
     */
    public function getFormattedNetVariancePercentageAttribute(): string
    {
        return number_format($this->net_variance_percentage, 2) . '%';
    }

    /**
     * Check if the budget is over budget for income.
     *
     * @return bool
     */
    public function isOverBudgetForIncome(): bool
    {
        return $this->total_actual_income < $this->total_income;
    }

    /**
     * Check if the budget is under budget for income.
     *
     * @return bool
     */
    public function isUnderBudgetForIncome(): bool
    {
        return $this->total_actual_income > $this->total_income;
    }

    /**
     * Check if the budget is on budget for income.
     *
     * @return bool
     */
    public function isOnBudgetForIncome(): bool
    {
        return $this->total_actual_income == $this->total_income;
    }

    /**
     * Check if the budget is over budget for expense.
     *
     * @return bool
     */
    public function isOverBudgetForExpense(): bool
    {
        return $this->total_actual_expense > $this->total_expense;
    }

    /**
     * Check if the budget is under budget for expense.
     *
     * @return bool
     */
    public function isUnderBudgetForExpense(): bool
    {
        return $this->total_actual_expense < $this->total_expense;
    }

    /**
     * Check if the budget is on budget for expense.
     *
     * @return bool
     */
    public function isOnBudgetForExpense(): bool
    {
        return $this->total_actual_expense == $this->total_expense;
    }

    /**
     * Check if the budget is over budget for net amount.
     *
     * @return bool
     */
    public function isOverBudgetForNetAmount(): bool
    {
        return $this->actual_net_amount < $this->net_amount;
    }

    /**
     * Check if the budget is under budget for net amount.
     *
     * @return bool
     */
    public function isUnderBudgetForNetAmount(): bool
    {
        return $this->actual_net_amount > $this->net_amount;
    }

    /**
     * Check if the budget is on budget for net amount.
     *
     * @return bool
     */
    public function isOnBudgetForNetAmount(): bool
    {
        return $this->actual_net_amount == $this->net_amount;
    }

    /**
     * Get the income status.
     *
     * @return string
     */
    public function getIncomeStatusAttribute(): string
    {
        if ($this->isOverBudgetForIncome()) {
            return 'Over Budget';
        }

        if ($this->isUnderBudgetForIncome()) {
            return 'Under Budget';
        }

        return 'On Budget';
    }

    /**
     * Get the income status color.
     *
     * @return string
     */
    public function getIncomeStatusColorAttribute(): string
    {
        if ($this->isOverBudgetForIncome()) {
            return 'danger';
        }

        if ($this->isUnderBudgetForIncome()) {
            return 'success';
        }

        return 'primary';
    }

    /**
     * Get the expense status.
     *
     * @return string
     */
    public function getExpenseStatusAttribute(): string
    {
        if ($this->isOverBudgetForExpense()) {
            return 'Over Budget';
        }

        if ($this->isUnderBudgetForExpense()) {
            return 'Under Budget';
        }

        return 'On Budget';
    }

    /**
     * Get the expense status color.
     *
     * @return string
     */
    public function getExpenseStatusColorAttribute(): string
    {
        if ($this->isOverBudgetForExpense()) {
            return 'danger';
        }

        if ($this->isUnderBudgetForExpense()) {
            return 'success';
        }

        return 'primary';
    }

    /**
     * Get the net amount status.
     *
     * @return string
     */
    public function getNetAmountStatusAttribute(): string
    {
        if ($this->isOverBudgetForNetAmount()) {
            return 'Over Budget';
        }

        if ($this->isUnderBudgetForNetAmount()) {
            return 'Under Budget';
        }

        return 'On Budget';
    }

    /**
     * Get the net amount status color.
     *
     * @return string
     */
    public function getNetAmountStatusColorAttribute(): string
    {
        if ($this->isOverBudgetForNetAmount()) {
            return 'danger';
        }

        if ($this->isUnderBudgetForNetAmount()) {
            return 'success';
        }

        return 'primary';
    }

    /**
     * Get the overall status.
     *
     * @return string
     */
    public function getOverallStatusAttribute(): string
    {
        if ($this->isOverBudgetForNetAmount()) {
            return 'Over Budget';
        }

        if ($this->isUnderBudgetForNetAmount()) {
            return 'Under Budget';
        }

        return 'On Budget';
    }

    /**
     * Get the overall status color.
     *
     * @return string
     */
    public function getOverallStatusColorAttribute(): string
    {
        if ($this->isOverBudgetForNetAmount()) {
            return 'danger';
        }

        if ($this->isUnderBudgetForNetAmount()) {
            return 'success';
        }

        return 'primary';
    }

    /**
     * Get the period display.
     *
     * @return string
     */
    public function getPeriodDisplayAttribute(): string
    {
        if ($this->isYearly()) {
            return $this->year;
        }

        if ($this->isQuarterly()) {
            return 'Q' . $this->quarter . ' ' . $this->year;
        }

        if ($this->isMonthly()) {
            return date('F', mktime(0, 0, 0, $this->month, 1)) . ' ' . $this->year;
        }

        return $this->formatted_start_date . ' - ' . $this->formatted_end_date;
    }

    /**
     * Scope a query to only include active budgets.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include inactive budgets.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Scope a query to only include yearly budgets.
     */
    public function scopeYearly($query)
    {
        return $query->where('period', 'yearly');
    }

    /**
     * Scope a query to only include quarterly budgets.
     */
    public function scopeQuarterly($query)
    {
        return $query->where('period', 'quarterly');
    }

    /**
     * Scope a query to only include monthly budgets.
     */
    public function scopeMonthly($query)
    {
        return $query->where('period', 'monthly');
    }

    /**
     * Scope a query to only include custom budgets.
     */
    public function scopeCustom($query)
    {
        return $query->where('period', 'custom');
    }

    /**
     * Scope a query to only include budgets for a specific year.
     */
    public function scopeForYear($query, $year)
    {
        return $query->where('year', $year);
    }

    /**
     * Scope a query to only include budgets for a specific quarter.
     */
    public function scopeForQuarter($query, $quarter)
    {
        return $query->where('quarter', $quarter);
    }

    /**
     * Scope a query to only include budgets for a specific month.
     */
    public function scopeForMonth($query, $month)
    {
        return $query->where('month', $month);
    }

    /**
     * Scope a query to only include budgets for a specific department.
     */
    public function scopeForDepartment($query, $department)
    {
        return $query->where('department', $department);
    }

    /**
     * Scope a query to only include budgets with a start date within a specific date range.
     */
    public function scopeStartDateBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('start_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include budgets with an end date within a specific date range.
     */
    public function scopeEndDateBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('end_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include budgets with a total income greater than a specific value.
     */
    public function scopeWithTotalIncomeGreaterThan($query, $amount)
    {
        return $query->where('total_income', '>', $amount);
    }

    /**
     * Scope a query to only include budgets with a total income less than a specific value.
     */
    public function scopeWithTotalIncomeLessThan($query, $amount)
    {
        return $query->where('total_income', '<', $amount);
    }

    /**
     * Scope a query to only include budgets with a total income between two values.
     */
    public function scopeWithTotalIncomeBetween($query, $min, $max)
    {
        return $query->whereBetween('total_income', [$min, $max]);
    }

    /**
     * Scope a query to only include budgets with a total expense greater than a specific value.
     */
    public function scopeWithTotalExpenseGreaterThan($query, $amount)
    {
        return $query->where('total_expense', '>', $amount);
    }

    /**
     * Scope a query to only include budgets with a total expense less than a specific value.
     */
    public function scopeWithTotalExpenseLessThan($query, $amount)
    {
        return $query->where('total_expense', '<', $amount);
    }

    /**
     * Scope a query to only include budgets with a total expense between two values.
     */
    public function scopeWithTotalExpenseBetween($query, $min, $max)
    {
        return $query->whereBetween('total_expense', [$min, $max]);
    }

    /**
     * Scope a query to only include budgets with a net amount greater than a specific value.
     */
    public function scopeWithNetAmountGreaterThan($query, $amount)
    {
        return $query->where('net_amount', '>', $amount);
    }

    /**
     * Scope a query to only include budgets with a net amount less than a specific value.
     */
    public function scopeWithNetAmountLessThan($query, $amount)
    {
        return $query->where('net_amount', '<', $amount);
    }

    /**
     * Scope a query to only include budgets with a net amount between two values.
     */
    public function scopeWithNetAmountBetween($query, $min, $max)
    {
        return $query->whereBetween('net_amount', [$min, $max]);
    }

    /**
     * Scope a query to only include budgets created by a specific user.
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    /**
     * Scope a query to only include budgets updated by a specific user.
     */
    public function scopeUpdatedBy($query, $userId)
    {
        return $query->where('updated_by', $userId);
    }

    /**
     * Scope a query to only include budgets that are over budget for income.
     */
    public function scopeOverBudgetForIncome($query)
    {
        return $query->whereHas('incomeItems', function ($q) {
            $q->whereRaw('actual_amount < amount');
        });
    }

    /**
     * Scope a query to only include budgets that are under budget for income.
     */
    public function scopeUnderBudgetForIncome($query)
    {
        return $query->whereHas('incomeItems', function ($q) {
            $q->whereRaw('actual_amount > amount');
        });
    }

    /**
     * Scope a query to only include budgets that are over budget for expense.
     */
    public function scopeOverBudgetForExpense($query)
    {
        return $query->whereHas('expenseItems', function ($q) {
            $q->whereRaw('actual_amount > amount');
        });
    }

    /**
     * Scope a query to only include budgets that are under budget for expense.
     */
    public function scopeUnderBudgetForExpense($query)
    {
        return $query->whereHas('expenseItems', function ($q) {
            $q->whereRaw('actual_amount < amount');
        });
    }
}
