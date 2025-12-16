<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetDisposal extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'asset_id',
        'disposal_date',
        'disposal_type',
        'disposal_amount',
        'book_value_at_disposal',
        'gain_loss',
        'journal_id',
        'buyer_name',
        'buyer_contact',
        'documents',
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
        'disposal_date' => 'date',
        'disposal_amount' => 'decimal:2',
        'book_value_at_disposal' => 'decimal:2',
        'gain_loss' => 'decimal:2',
    ];

    /**
     * Get the asset that owns the disposal record.
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    /**
     * Get the journal entry for the disposal.
     */
    public function journal(): BelongsTo
    {
        return $this->belongsTo(Journal::class);
    }

    /**
     * Get the user who created the disposal record.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the disposal record.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the formatted disposal date.
     *
     * @return string
     */
    public function getFormattedDisposalDateAttribute(): string
    {
        return $this->disposal_date ? $this->disposal_date->format('Y-m-d') : '';
    }

    /**
     * Get the formatted disposal amount.
     *
     * @return string
     */
    public function getFormattedDisposalAmountAttribute(): string
    {
        return number_format($this->disposal_amount, 2);
    }

    /**
     * Get the formatted book value at disposal.
     *
     * @return string
     */
    public function getFormattedBookValueAtDisposalAttribute(): string
    {
        return number_format($this->book_value_at_disposal, 2);
    }

    /**
     * Get the formatted gain/loss.
     *
     * @return string
     */
    public function getFormattedGainLossAttribute(): string
    {
        return number_format($this->gain_loss, 2);
    }

    /**
     * Get the disposal type display.
     *
     * @return string
     */
    public function getDisposalTypeDisplayAttribute(): string
    {
        return ucfirst($this->disposal_type);
    }

    /**
     * Get the document array.
     *
     * @return array
     */
    public function getDocumentArrayAttribute(): array
    {
        return $this->documents ? explode(',', $this->documents) : [];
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
     * Check if the disposal resulted in a gain.
     *
     * @return bool
     */
    public function isGain(): bool
    {
        return $this->gain_loss > 0;
    }

    /**
     * Check if the disposal resulted in a loss.
     *
     * @return bool
     */
    public function isLoss(): bool
    {
        return $this->gain_loss < 0;
    }

    /**
     * Check if the disposal resulted in no gain or loss.
     *
     * @return bool
     */
    public function isBreakEven(): bool
    {
        return $this->gain_loss == 0;
    }

    /**
     * Get the gain/loss status.
     *
     * @return string
     */
    public function getGainLossStatusAttribute(): string
    {
        if ($this->isGain()) {
            return 'Gain';
        } elseif ($this->isLoss()) {
            return 'Loss';
        } else {
            return 'Break Even';
        }
    }

    /**
     * Get the gain/loss status color.
     *
     * @return string
     */
    public function getGainLossStatusColorAttribute(): string
    {
        if ($this->isGain()) {
            return 'success';
        } elseif ($this->isLoss()) {
            return 'danger';
        } else {
            return 'secondary';
        }
    }

    /**
     * Get the gain/loss percentage.
     *
     * @return float
     */
    public function getGainLossPercentageAttribute(): float
    {
        if ($this->book_value_at_disposal > 0) {
            return ($this->gain_loss / $this->book_value_at_disposal) * 100;
        }
        return 0;
    }

    /**
     * Get the formatted gain/loss percentage.
     *
     * @return string
     */
    public function getFormattedGainLossPercentageAttribute(): string
    {
        return number_format($this->gain_loss_percentage, 2) . '%';
    }

    /**
     * Scope a query to only include disposal records for a specific asset.
     */
    public function scopeForAsset($query, $assetId)
    {
        return $query->where('asset_id', $assetId);
    }

    /**
     * Scope a query to only include disposal records with a disposal date within a specific date range.
     */
    public function scopeDisposalDateBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('disposal_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include disposal records with a disposal date before a specific date.
     */
    public function scopeDisposalDateBefore($query, $date)
    {
        return $query->where('disposal_date', '<', $date);
    }

    /**
     * Scope a query to only include disposal records with a disposal date after a specific date.
     */
    public function scopeDisposalDateAfter($query, $date)
    {
        return $query->where('disposal_date', '>', $date);
    }

    /**
     * Scope a query to only include disposal records of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('disposal_type', $type);
    }

    /**
     * Scope a query to only include disposal records with a disposal amount greater than a specific value.
     */
    public function scopeWithDisposalAmountGreaterThan($query, $amount)
    {
        return $query->where('disposal_amount', '>', $amount);
    }

    /**
     * Scope a query to only include disposal records with a disposal amount less than a specific value.
     */
    public function scopeWithDisposalAmountLessThan($query, $amount)
    {
        return $query->where('disposal_amount', '<', $amount);
    }

    /**
     * Scope a query to only include disposal records with a disposal amount between two values.
     */
    public function scopeWithDisposalAmountBetween($query, $min, $max)
    {
        return $query->whereBetween('disposal_amount', [$min, $max]);
    }

    /**
     * Scope a query to only include disposal records with a book value at disposal greater than a specific value.
     */
    public function scopeWithBookValueAtDisposalGreaterThan($query, $value)
    {
        return $query->where('book_value_at_disposal', '>', $value);
    }

    /**
     * Scope a query to only include disposal records with a book value at disposal less than a specific value.
     */
    public function scopeWithBookValueAtDisposalLessThan($query, $value)
    {
        return $query->where('book_value_at_disposal', '<', $value);
    }

    /**
     * Scope a query to only include disposal records with a book value at disposal between two values.
     */
    public function scopeWithBookValueAtDisposalBetween($query, $min, $max)
    {
        return $query->whereBetween('book_value_at_disposal', [$min, $max]);
    }

    /**
     * Scope a query to only include disposal records with a gain.
     */
    public function scopeWithGain($query)
    {
        return $query->where('gain_loss', '>', 0);
    }

    /**
     * Scope a query to only include disposal records with a loss.
     */
    public function scopeWithLoss($query)
    {
        return $query->where('gain_loss', '<', 0);
    }

    /**
     * Scope a query to only include disposal records with no gain or loss.
     */
    public function scopeWithBreakEven($query)
    {
        return $query->where('gain_loss', 0);
    }

    /**
     * Scope a query to only include disposal records with a gain/loss greater than a specific value.
     */
    public function scopeWithGainLossGreaterThan($query, $value)
    {
        return $query->where('gain_loss', '>', $value);
    }

    /**
     * Scope a query to only include disposal records with a gain/loss less than a specific value.
     */
    public function scopeWithGainLossLessThan($query, $value)
    {
        return $query->where('gain_loss', '<', $value);
    }

    /**
     * Scope a query to only include disposal records with a gain/loss between two values.
     */
    public function scopeWithGainLossBetween($query, $min, $max)
    {
        return $query->whereBetween('gain_loss', [$min, $max]);
    }

    /**
     * Scope a query to only include disposal records for a specific journal.
     */
    public function scopeForJournal($query, $journalId)
    {
        return $query->where('journal_id', $journalId);
    }

    /**
     * Scope a query to only include disposal records with a journal.
     */
    public function scopeWithJournal($query)
    {
        return $query->whereNotNull('journal_id');
    }

    /**
     * Scope a query to only include disposal records without a journal.
     */
    public function scopeWithoutJournal($query)
    {
        return $query->whereNull('journal_id');
    }

    /**
     * Scope a query to only include disposal records with a specific buyer name.
     */
    public function scopeWithBuyerName($query, $buyerName)
    {
        return $query->where('buyer_name', $buyerName);
    }

    /**
     * Scope a query to only include disposal records with a buyer name containing a specific string.
     */
    public function scopeWithBuyerNameContaining($query, $buyerName)
    {
        return $query->where('buyer_name', 'like', '%' . $buyerName . '%');
    }

    /**
     * Scope a query to only include disposal records with a specific buyer contact.
     */
    public function scopeWithBuyerContact($query, $buyerContact)
    {
        return $query->where('buyer_contact', $buyerContact);
    }

    /**
     * Scope a query to only include disposal records with a buyer contact containing a specific string.
     */
    public function scopeWithBuyerContactContaining($query, $buyerContact)
    {
        return $query->where('buyer_contact', 'like', '%' . $buyerContact . '%');
    }

    /**
     * Scope a query to only include disposal records created by a specific user.
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    /**
     * Scope a query to only include disposal records updated by a specific user.
     */
    public function scopeUpdatedBy($query, $userId)
    {
        return $query->where('updated_by', $userId);
    }

    /**
     * Scope a query to only include disposal records with notes containing a specific string.
     */
    public function scopeWithNotesContaining($query, $notes)
    {
        return $query->where('notes', 'like', '%' . $notes . '%');
    }

    /**
     * Scope a query to only include disposal records with documents.
     */
    public function scopeWithDocuments($query)
    {
        return $query->whereNotNull('documents');
    }

    /**
     * Scope a query to only include disposal records without documents.
     */
    public function scopeWithoutDocuments($query)
    {
        return $query->whereNull('documents');
    }

    /**
     * Scope a query to only include disposal records with a gain/loss percentage greater than a specific value.
     */
    public function scopeWithGainLossPercentageGreaterThan($query, $percentage)
    {
        return $query->whereRaw('(gain_loss / book_value_at_disposal) * 100 > ?', [$percentage]);
    }

    /**
     * Scope a query to only include disposal records with a gain/loss percentage less than a specific value.
     */
    public function scopeWithGainLossPercentageLessThan($query, $percentage)
    {
        return $query->whereRaw('(gain_loss / book_value_at_disposal) * 100 < ?', [$percentage]);
    }

    /**
     * Scope a query to only include disposal records with a gain/loss percentage between two values.
     */
    public function scopeWithGainLossPercentageBetween($query, $min, $max)
    {
        return $query->whereRaw('(gain_loss / book_value_at_disposal) * 100 BETWEEN ? AND ?', [$min, $max]);
    }
}
