<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinancialStatement extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'type',
        'start_date',
        'end_date',
        'status',
        'description',
        'parameters',
        'data',
        'file_path',
        'created_by',
        'updated_by',
        'approved_by',
        'approved_at',
        'generated_at',
        'published_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'parameters' => 'json',
        'data' => 'json',
        'approved_at' => 'datetime',
        'generated_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    /**
     * Get the user who created the financial statement.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the financial statement.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the user who approved the financial statement.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Check if the financial statement is a draft.
     *
     * @return bool
     */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * Check if the financial statement is generated.
     *
     * @return bool
     */
    public function isGenerated(): bool
    {
        return $this->status === 'generated';
    }

    /**
     * Check if the financial statement is approved.
     *
     * @return bool
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if the financial statement is published.
     *
     * @return bool
     */
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /**
     * Check if the financial statement is a balance sheet.
     *
     * @return bool
     */
    public function isBalanceSheet(): bool
    {
        return $this->type === 'balance_sheet';
    }

    /**
     * Check if the financial statement is an income statement.
     *
     * @return bool
     */
    public function isIncomeStatement(): bool
    {
        return $this->type === 'income_statement';
    }

    /**
     * Check if the financial statement is a cash flow statement.
     *
     * @return bool
     */
    public function isCashFlowStatement(): bool
    {
        return $this->type === 'cash_flow_statement';
    }

    /**
     * Check if the financial statement is a trial balance.
     *
     * @return bool
     */
    public function isTrialBalance(): bool
    {
        return $this->type === 'trial_balance';
    }

    /**
     * Check if the financial statement is a general ledger.
     *
     * @return bool
     */
    public function isGeneralLedger(): bool
    {
        return $this->type === 'general_ledger';
    }

    /**
     * Check if the financial statement is an accounts receivable report.
     *
     * @return bool
     */
    public function isAccountsReceivable(): bool
    {
        return $this->type === 'accounts_receivable';
    }

    /**
     * Check if the financial statement is an accounts payable report.
     *
     * @return bool
     */
    public function isAccountsPayable(): bool
    {
        return $this->type === 'accounts_payable';
    }

    /**
     * Check if the financial statement is a custom report.
     *
     * @return bool
     */
    public function isCustom(): bool
    {
        return $this->type === 'custom';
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
     * Get the formatted approved date.
     *
     * @return string|null
     */
    public function getFormattedApprovedAtAttribute(): ?string
    {
        return $this->approved_at ? $this->approved_at->format('Y-m-d H:i:s') : null;
    }

    /**
     * Get the formatted generated date.
     *
     * @return string|null
     */
    public function getFormattedGeneratedAtAttribute(): ?string
    {
        return $this->generated_at ? $this->generated_at->format('Y-m-d H:i:s') : null;
    }

    /**
     * Get the formatted published date.
     *
     * @return string|null
     */
    public function getFormattedPublishedAtAttribute(): ?string
    {
        return $this->published_at ? $this->published_at->format('Y-m-d H:i:s') : null;
    }

    /**
     * Get the period string (e.g., "Jan 1, 2023 - Dec 31, 2023").
     *
     * @return string
     */
    public function getPeriodStringAttribute(): string
    {
        return $this->start_date->format('M j, Y') . ' - ' . $this->end_date->format('M j, Y');
    }

    /**
     * Get the file URL.
     *
     * @return string|null
     */
    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path ? asset($this->file_path) : null;
    }

    /**
     * Get the file extension.
     *
     * @return string|null
     */
    public function getFileExtensionAttribute(): ?string
    {
        return $this->file_path ? pathinfo($this->file_path, PATHINFO_EXTENSION) : null;
    }

    /**
     * Check if the file is a PDF.
     *
     * @return bool
     */
    public function getIsPdfAttribute(): bool
    {
        return $this->file_extension === 'pdf';
    }

    /**
     * Check if the file is an Excel file.
     *
     * @return bool
     */
    public function getIsExcelAttribute(): bool
    {
        return in_array($this->file_extension, ['xlsx', 'xls']);
    }

    /**
     * Scope a query to only include financial statements of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include financial statements with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include draft financial statements.
     */
    public function scopeDrafts($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope a query to only include generated financial statements.
     */
    public function scopeGenerated($query)
    {
        return $query->where('status', 'generated');
    }

    /**
     * Scope a query to only include approved financial statements.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include published financial statements.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope a query to only include balance sheets.
     */
    public function scopeBalanceSheets($query)
    {
        return $query->where('type', 'balance_sheet');
    }

    /**
     * Scope a query to only include income statements.
     */
    public function scopeIncomeStatements($query)
    {
        return $query->where('type', 'income_statement');
    }

    /**
     * Scope a query to only include cash flow statements.
     */
    public function scopeCashFlowStatements($query)
    {
        return $query->where('type', 'cash_flow_statement');
    }

    /**
     * Scope a query to only include trial balances.
     */
    public function scopeTrialBalances($query)
    {
        return $query->where('type', 'trial_balance');
    }

    /**
     * Scope a query to only include general ledgers.
     */
    public function scopeGeneralLedgers($query)
    {
        return $query->where('type', 'general_ledger');
    }

    /**
     * Scope a query to only include accounts receivable reports.
     */
    public function scopeAccountsReceivable($query)
    {
        return $query->where('type', 'accounts_receivable');
    }

    /**
     * Scope a query to only include accounts payable reports.
     */
    public function scopeAccountsPayable($query)
    {
        return $query->where('type', 'accounts_payable');
    }

    /**
     * Scope a query to only include custom reports.
     */
    public function scopeCustomReports($query)
    {
        return $query->where('type', 'custom');
    }

    /**
     * Scope a query to only include financial statements within a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('start_date', [$startDate, $endDate])
            ->orWhereBetween('end_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include financial statements created by a specific user.
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    /**
     * Scope a query to only include financial statements updated by a specific user.
     */
    public function scopeUpdatedBy($query, $userId)
    {
        return $query->where('updated_by', $userId);
    }

    /**
     * Scope a query to only include financial statements approved by a specific user.
     */
    public function scopeApprovedBy($query, $userId)
    {
        return $query->where('approved_by', $userId);
    }

    /**
     * Scope a query to only include financial statements with a file.
     */
    public function scopeWithFile($query)
    {
        return $query->whereNotNull('file_path');
    }

    /**
     * Scope a query to only include financial statements without a file.
     */
    public function scopeWithoutFile($query)
    {
        return $query->whereNull('file_path');
    }

    /**
     * Scope a query to only include financial statements with data.
     */
    public function scopeWithData($query)
    {
        return $query->whereNotNull('data');
    }

    /**
     * Scope a query to only include financial statements without data.
     */
    public function scopeWithoutData($query)
    {
        return $query->whereNull('data');
    }
}
