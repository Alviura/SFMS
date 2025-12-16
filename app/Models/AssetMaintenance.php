<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetMaintenance extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'asset_id',
        'maintenance_date',
        'type',
        'title',
        'description',
        'cost',
        'performed_by',
        'invoice_number',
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
        'maintenance_date' => 'date',
        'cost' => 'decimal:2',
    ];

    /**
     * Get the asset that owns the maintenance record.
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    /**
     * Get the user who created the maintenance record.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the maintenance record.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the formatted maintenance date.
     *
     * @return string
     */
    public function getFormattedMaintenanceDateAttribute(): string
    {
        return $this->maintenance_date ? $this->maintenance_date->format('Y-m-d') : '';
    }

    /**
     * Get the formatted cost.
     *
     * @return string
     */
    public function getFormattedCostAttribute(): string
    {
        return number_format($this->cost, 2);
    }

    /**
     * Get the type display.
     *
     * @return string
     */
    public function getTypeDisplayAttribute(): string
    {
        return ucfirst($this->type);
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
     * Scope a query to only include maintenance records of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include maintenance records for a specific asset.
     */
    public function scopeForAsset($query, $assetId)
    {
        return $query->where('asset_id', $assetId);
    }

    /**
     * Scope a query to only include maintenance records with a maintenance date within a specific date range.
     */
    public function scopeMaintenanceDateBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('maintenance_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include maintenance records with a maintenance date before a specific date.
     */
    public function scopeMaintenanceDateBefore($query, $date)
    {
        return $query->where('maintenance_date', '<', $date);
    }

    /**
     * Scope a query to only include maintenance records with a maintenance date after a specific date.
     */
    public function scopeMaintenanceDateAfter($query, $date)
    {
        return $query->where('maintenance_date', '>', $date);
    }

    /**
     * Scope a query to only include maintenance records with a cost greater than a specific value.
     */
    public function scopeWithCostGreaterThan($query, $cost)
    {
        return $query->where('cost', '>', $cost);
    }

    /**
     * Scope a query to only include maintenance records with a cost less than a specific value.
     */
    public function scopeWithCostLessThan($query, $cost)
    {
        return $query->where('cost', '<', $cost);
    }

    /**
     * Scope a query to only include maintenance records with a cost between two values.
     */
    public function scopeWithCostBetween($query, $min, $max)
    {
        return $query->whereBetween('cost', [$min, $max]);
    }

    /**
     * Scope a query to only include maintenance records created by a specific user.
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    /**
     * Scope a query to only include maintenance records updated by a specific user.
     */
    public function scopeUpdatedBy($query, $userId)
    {
        return $query->where('updated_by', $userId);
    }

    /**
     * Scope a query to only include maintenance records with a title containing a specific string.
     */
    public function scopeWithTitleContaining($query, $title)
    {
        return $query->where('title', 'like', '%' . $title . '%');
    }

    /**
     * Scope a query to only include maintenance records with a description containing a specific string.
     */
    public function scopeWithDescriptionContaining($query, $description)
    {
        return $query->where('description', 'like', '%' . $description . '%');
    }

    /**
     * Scope a query to only include maintenance records with a specific performed by value.
     */
    public function scopePerformedBy($query, $performedBy)
    {
        return $query->where('performed_by', $performedBy);
    }

    /**
     * Scope a query to only include maintenance records with a performed by value containing a specific string.
     */
    public function scopeWithPerformedByContaining($query, $performedBy)
    {
        return $query->where('performed_by', 'like', '%' . $performedBy . '%');
    }

    /**
     * Scope a query to only include maintenance records with a specific invoice number.
     */
    public function scopeWithInvoiceNumber($query, $invoiceNumber)
    {
        return $query->where('invoice_number', $invoiceNumber);
    }

    /**
     * Scope a query to only include maintenance records with an invoice number containing a specific string.
     */
    public function scopeWithInvoiceNumberContaining($query, $invoiceNumber)
    {
        return $query->where('invoice_number', 'like', '%' . $invoiceNumber . '%');
    }

    /**
     * Scope a query to only include maintenance records with notes containing a specific string.
     */
    public function scopeWithNotesContaining($query, $notes)
    {
        return $query->where('notes', 'like', '%' . $notes . '%');
    }

    /**
     * Scope a query to only include maintenance records with documents.
     */
    public function scopeWithDocuments($query)
    {
        return $query->whereNotNull('documents');
    }

    /**
     * Scope a query to only include maintenance records without documents.
     */
    public function scopeWithoutDocuments($query)
    {
        return $query->whereNull('documents');
    }
}
