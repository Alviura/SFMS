<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetDepreciation extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'asset_id',
        'depreciation_date',
        'depreciation_amount',
        'book_value_before',
        'book_value_after',
        'journal_id',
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
        'depreciation_date' => 'date',
        'depreciation_amount' => 'decimal:2',
        'book_value_before' => 'decimal:2',
        'book_value_after' => 'decimal:2',
    ];

    /**
     * Get the asset that owns the depreciation record.
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    /**
     * Get the journal entry for the depreciation.
     */
    public function journal(): BelongsTo
    {
        return $this->belongsTo(Journal::class);
    }

    /**
     * Get the user who created the depreciation record.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the depreciation record.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the formatted depreciation date.
     *
     * @return string
     */
    public function getFormattedDepreciationDateAttribute(): string
    {
        return $this->depreciation_date ? $this->depreciation_date->format('Y-m-d') : '';
    }

    /**
     * Get the formatted depreciation amount.
     *
     * @return string
     */
    public function getFormattedDepreciationAmountAttribute(): string
    {
        return number_format($this->depreciation_amount, 2);
    }

    /**
     * Get the formatted book value before.
     *
     * @return string
     */
    public function getFormattedBookValueBeforeAttribute(): string
    {
        return number_format($this->book_value_before, 2);
    }

    /**
     * Get the formatted book value after.
     *
     * @return string
     */
    public function getFormattedBookValueAfterAttribute(): string
    {
        return number_format($this->book_value_after, 2);
    }

    /**
     * Get the asset name.
     *
     * @return string|null
     */
    public function getAssetNameAttribute(): ?string
    {
        return $this->asset ? $this->asset->name : null;
    }

    /**
     * Get the asset code.
     *
     * @return string|null
     */
    public function getAssetCodeAttribute(): ?string
    {
        return $this->asset ? $this->asset->asset_code : null;
    }

    /**
     * Get the journal number.
     *
     * @return string|null
     */
    public function getJournalNumberAttribute(): ?string
    {
        return $this->journal ? $this->journal->journal_number : null;
    }

    /**
     * Get the depreciation percentage.
     *
     * @return float
     */
    public function getDepreciationPercentageAttribute(): float
    {
        if ($this->book_value_before > 0) {
            return ($this->depreciation_amount / $this->book_value_before) * 100;
        }
        return 0;
    }

    /**
     * Get the formatted depreciation percentage.
     *
     * @return string
     */
    public function getFormattedDepreciationPercentageAttribute(): string
    {
        return number_format($this->depreciation_percentage, 2) . '%';
    }

    /**
     * Scope a query to only include depreciation records for a specific asset.
     */
    public function scopeForAsset($query, $assetId)
    {
        return $query->where('asset_id', $assetId);
    }

    /**
     * Scope a query to only include depreciation records with a depreciation date within a specific date range.
     */
    public function scopeDepreciationDateBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('depreciation_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include depreciation records with a depreciation date before a specific date.
     */
    public function scopeDepreciationDateBefore($query, $date)
    {
        return $query->where('depreciation_date', '<', $date);
    }

    /**
     * Scope a query to only include depreciation records with a depreciation date after a specific date.
     */
    public function scopeDepreciationDateAfter($query, $date)
    {
        return $query->where('depreciation_date', '>', $date);
    }

    /**
     * Scope a query to only include depreciation records with a depreciation amount greater than a specific value.
     */
    public function scopeWithDepreciationAmountGreaterThan($query, $amount)
    {
        return $query->where('depreciation_amount', '>', $amount);
    }

    /**
     * Scope a query to only include depreciation records with a depreciation amount less than a specific value.
     */
    public function scopeWithDepreciationAmountLessThan($query, $amount)
    {
        return $query->where('depreciation_amount', '<', $amount);
    }

    /**
     * Scope a query to only include depreciation records with a depreciation amount between two values.
     */
    public function scopeWithDepreciationAmountBetween($query, $min, $max)
    {
        return $query->whereBetween('depreciation_amount', [$min, $max]);
    }

    /**
     * Scope a query to only include depreciation records with a book value before greater than a specific value.
     */
    public function scopeWithBookValueBeforeGreaterThan($query, $value)
    {
        return $query->where('book_value_before', '>', $value);
    }

    /**
     * Scope a query to only include depreciation records with a book value before less than a specific value.
     */
    public function scopeWithBookValueBeforeLessThan($query, $value)
    {
        return $query->where('book_value_before', '<', $value);
    }

    /**
     * Scope a query to only include depreciation records with a book value before between two values.
     */
    public function scopeWithBookValueBeforeBetween($query, $min, $max)
    {
        return $query->whereBetween('book_value_before', [$min, $max]);
    }

    /**
     * Scope a query to only include depreciation records with a book value after greater than a specific value.
     */
    public function scopeWithBookValueAfterGreaterThan($query, $value)
    {
        return $query->where('book_value_after', '>', $value);
    }

    /**
     * Scope a query to only include depreciation records with a book value after less than a specific value.
     */
    public function scopeWithBookValueAfterLessThan($query, $value)
    {
        return $query->where('book_value_after', '<', $value);
    }

    /**
     * Scope a query to only include depreciation records with a book value after between two values.
     */
    public function scopeWithBookValueAfterBetween($query, $min, $max)
    {
        return $query->whereBetween('book_value_after', [$min, $max]);
    }

    /**
     * Scope a query to only include depreciation records for a specific journal.
     */
    public function scopeForJournal($query, $journalId)
    {
        return $query->where('journal_id', $journalId);
    }

    /**
     * Scope a query to only include depreciation records with a journal.
     */
    public function scopeWithJournal($query)
    {
        return $query->whereNotNull('journal_id');
    }

    /**
     * Scope a query to only include depreciation records without a journal.
     */
    public function scopeWithoutJournal($query)
    {
        return $query->whereNull('journal_id');
    }

    /**
     * Scope a query to only include depreciation records created by a specific user.
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    /**
     * Scope a query to only include depreciation records updated by a specific user.
     */
    public function scopeUpdatedBy($query, $userId)
    {
        return $query->where('updated_by', $userId);
    }

    /**
     * Scope a query to only include depreciation records with notes containing a specific string.
     */
    public function scopeWithNotesContaining($query, $notes)
    {
        return $query->where('notes', 'like', '%' . $notes . '%');
    }

    /**
     * Scope a query to only include depreciation records with a depreciation percentage greater than a specific value.
     */
    public function scopeWithDepreciationPercentageGreaterThan($query, $percentage)
    {
        return $query->whereRaw('(depreciation_amount / book_value_before) * 100 > ?', [$percentage]);
    }

    /**
     * Scope a query to only include depreciation records with a depreciation percentage less than a specific value.
     */
    public function scopeWithDepreciationPercentageLessThan($query, $percentage)
    {
        return $query->whereRaw('(depreciation_amount / book_value_before) * 100 < ?', [$percentage]);
    }

    /**
     * Scope a query to only include depreciation records with a depreciation percentage between two values.
     */
    public function scopeWithDepreciationPercentageBetween($query, $min, $max)
    {
        return $query->whereRaw('(depreciation_amount / book_value_before) * 100 BETWEEN ? AND ?', [$min, $max]);
    }
}
