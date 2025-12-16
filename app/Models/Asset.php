<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'asset_code',
        'category_id',
        'status',
        'description',
        'purchase_date',
        'purchase_cost',
        'current_value',
        'salvage_value',
        'useful_life_years',
        'depreciation_method',
        'depreciation_rate',
        'last_depreciation_date',
        'next_depreciation_date',
        'account_id',
        'accumulated_depreciation_account_id',
        'depreciation_expense_account_id',
        'location',
        'serial_number',
        'model',
        'manufacturer',
        'warranty_expiry_date',
        'vendor',
        'vendor_contact',
        'insurance_policy_number',
        'insurance_expiry_date',
        'documents',
        'image',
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
        'purchase_date' => 'date',
        'warranty_expiry_date' => 'date',
        'insurance_expiry_date' => 'date',
        'purchase_cost' => 'decimal:2',
        'current_value' => 'decimal:2',
        'salvage_value' => 'decimal:2',
        'depreciation_rate' => 'decimal:2',
        'last_depreciation_date' => 'date',
        'next_depreciation_date' => 'date',
    ];

    /**
     * Get the category that owns the asset.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class, 'category_id');
    }

    /**
     * Get the employee that owns the asset.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * Get the user who created the asset.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the asset.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the maintenance records for the asset.
     */
    public function maintenances(): HasMany
    {
        return $this->hasMany(AssetMaintenance::class);
    }

    /**
     * Get the depreciation records for the asset.
     */
    public function depreciations(): HasMany
    {
        return $this->hasMany(AssetDepreciation::class);
    }

    /**
     * Get the disposal record for the asset.
     */
    public function disposal(): HasMany
    {
        return $this->hasMany(AssetDisposal::class);
    }

    /**
     * Get the formatted purchase date.
     *
     * @return string
     */
    public function getFormattedPurchaseDateAttribute(): string
    {
        return $this->purchase_date ? $this->purchase_date->format('Y-m-d') : '';
    }

    /**
     * Get the formatted warranty expiry date.
     *
     * @return string
     */
    public function getFormattedWarrantyExpiryAttribute(): string
    {
        return $this->warranty_expiry ? $this->warranty_expiry->format('Y-m-d') : '';
    }

    /**
     * Get the formatted purchase cost.
     *
     * @return string
     */
    public function getFormattedPurchaseCostAttribute(): string
    {
        return number_format($this->purchase_cost, 2);
    }

    /**
     * Get the formatted salvage value.
     *
     * @return string
     */
    public function getFormattedSalvageValueAttribute(): string
    {
        return number_format($this->salvage_value, 2);
    }

    /**
     * Get the formatted current book value.
     *
     * @return string
     */
    public function getFormattedCurrentBookValueAttribute(): string
    {
        return number_format($this->current_book_value, 2);
    }

    /**
     * Get the formatted accumulated depreciation.
     *
     * @return string
     */
    public function getFormattedAccumulatedDepreciationAttribute(): string
    {
        return number_format($this->accumulated_depreciation, 2);
    }

    /**
     * Get the formatted last depreciation date.
     *
     * @return string
     */
    public function getFormattedLastDepreciationDateAttribute(): string
    {
        return $this->last_depreciation_date ? $this->last_depreciation_date->format('Y-m-d') : '';
    }

    /**
     * Get the formatted next depreciation date.
     *
     * @return string
     */
    public function getFormattedNextDepreciationDateAttribute(): string
    {
        return $this->next_depreciation_date ? $this->next_depreciation_date->format('Y-m-d') : '';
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
     * Get the image array.
     *
     * @return array
     */
    public function getImageArrayAttribute(): array
    {
        return $this->images ? explode(',', $this->images) : [];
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
     * Get the category name.
     *
     * @return string|null
     */
    public function getCategoryNameAttribute(): ?string
    {
        return $this->category ? $this->category->name : null;
    }

    /**
     * Get the employee name.
     *
     * @return string|null
     */
    public function getEmployeeNameAttribute(): ?string
    {
        return $this->employee ? $this->employee->full_name : null;
    }

    /**
     * Get the depreciation percentage.
     *
     * @return float
     */
    public function getDepreciationPercentageAttribute(): float
    {
        return $this->useful_life > 0 ? (100 / $this->useful_life) : 0;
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
     * Get the depreciation amount per year.
     *
     * @return float
     */
    public function getDepreciationAmountPerYearAttribute(): float
    {
        if ($this->depreciation_method === 'straight_line') {
            return ($this->purchase_cost - $this->salvage_value) / $this->useful_life;
        }

        return 0;
    }

    /**
     * Get the formatted depreciation amount per year.
     *
     * @return string
     */
    public function getFormattedDepreciationAmountPerYearAttribute(): string
    {
        return number_format($this->depreciation_amount_per_year, 2);
    }

    /**
     * Get the depreciation amount per month.
     *
     * @return float
     */
    public function getDepreciationAmountPerMonthAttribute(): float
    {
        return $this->depreciation_amount_per_year / 12;
    }

    /**
     * Get the formatted depreciation amount per month.
     *
     * @return string
     */
    public function getFormattedDepreciationAmountPerMonthAttribute(): string
    {
        return number_format($this->depreciation_amount_per_month, 2);
    }

    /**
     * Get the remaining useful life in years.
     *
     * @return float
     */
    public function getRemainingUsefulLifeAttribute(): float
    {
        if (!$this->purchase_date) {
            return 0;
        }

        $purchaseDate = $this->purchase_date;
        $now = now();
        $yearsSincePurchase = $now->diffInDays($purchaseDate) / 365.25;
        $remainingLife = $this->useful_life - $yearsSincePurchase;

        return max(0, $remainingLife);
    }

    /**
     * Get the formatted remaining useful life.
     *
     * @return string
     */
    public function getFormattedRemainingUsefulLifeAttribute(): string
    {
        $remainingLife = $this->remaining_useful_life;
        $years = floor($remainingLife);
        $months = floor(($remainingLife - $years) * 12);

        if ($years > 0 && $months > 0) {
            return $years . ' year' . ($years > 1 ? 's' : '') . ' ' . $months . ' month' . ($months > 1 ? 's' : '');
        } elseif ($years > 0) {
            return $years . ' year' . ($years > 1 ? 's' : '');
        } elseif ($months > 0) {
            return $months . ' month' . ($months > 1 ? 's' : '');
        } else {
            return 'Fully depreciated';
        }
    }

    /**
     * Check if the asset is active.
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if the asset is disposed.
     *
     * @return bool
     */
    public function isDisposed(): bool
    {
        return $this->status === 'disposed';
    }

    /**
     * Check if the asset is under maintenance.
     *
     * @return bool
     */
    public function isUnderMaintenance(): bool
    {
        return $this->status === 'maintenance';
    }

    /**
     * Check if the asset is retired.
     *
     * @return bool
     */
    public function isRetired(): bool
    {
        return $this->status === 'retired';
    }

    /**
     * Check if the asset is in storage.
     *
     * @return bool
     */
    public function isInStorage(): bool
    {
        return $this->status === 'storage';
    }

    /**
     * Check if the asset is assigned to an employee.
     *
     * @return bool
     */
    public function isAssigned(): bool
    {
        return $this->employee_id !== null;
    }

    /**
     * Check if the asset is under warranty.
     *
     * @return bool
     */
    public function isUnderWarranty(): bool
    {
        return $this->warranty_expiry && $this->warranty_expiry->isFuture();
    }

    /**
     * Check if the asset is fully depreciated.
     *
     * @return bool
     */
    public function isFullyDepreciated(): bool
    {
        return $this->current_book_value <= $this->salvage_value;
    }

    /**
     * Get the status display.
     *
     * @return string
     */
    public function getStatusDisplayAttribute(): string
    {
        return ucfirst($this->status);
    }

    /**
     * Get the condition display.
     *
     * @return string
     */
    public function getConditionDisplayAttribute(): string
    {
        return ucfirst($this->condition);
    }

    /**
     * Get the depreciation method display.
     *
     * @return string
     */
    public function getDepreciationMethodDisplayAttribute(): string
    {
        if ($this->depreciation_method === 'straight_line') {
            return 'Straight Line';
        } elseif ($this->depreciation_method === 'declining_balance') {
            return 'Declining Balance';
        } elseif ($this->depreciation_method === 'sum_of_years_digits') {
            return 'Sum of Years Digits';
        } elseif ($this->depreciation_method === 'units_of_production') {
            return 'Units of Production';
        } else {
            return ucfirst($this->depreciation_method);
        }
    }

    /**
     * Get the warranty status.
     *
     * @return string
     */
    public function getWarrantyStatusAttribute(): string
    {
        if (!$this->warranty_expiry) {
            return 'No Warranty';
        }

        if ($this->isUnderWarranty()) {
            return 'Under Warranty';
        }

        return 'Warranty Expired';
    }

    /**
     * Get the warranty status color.
     *
     * @return string
     */
    public function getWarrantyStatusColorAttribute(): string
    {
        if (!$this->warranty_expiry) {
            return 'secondary';
        }

        if ($this->isUnderWarranty()) {
            return 'success';
        }

        return 'danger';
    }

    /**
     * Get the days until warranty expiry.
     *
     * @return int|null
     */
    public function getDaysUntilWarrantyExpiryAttribute(): ?int
    {
        if (!$this->warranty_expiry) {
            return null;
        }

        if ($this->warranty_expiry->isPast()) {
            return 0;
        }

        return now()->diffInDays($this->warranty_expiry);
    }

    /**
     * Get the formatted days until warranty expiry.
     *
     * @return string
     */
    public function getFormattedDaysUntilWarrantyExpiryAttribute(): string
    {
        if (!$this->warranty_expiry) {
            return 'No Warranty';
        }

        if ($this->warranty_expiry->isPast()) {
            return 'Expired ' . $this->warranty_expiry->diffForHumans();
        }

        return $this->warranty_expiry->diffForHumans();
    }

    /**
     * Get the depreciation progress percentage.
     *
     * @return float
     */
    public function getDepreciationProgressPercentageAttribute(): float
    {
        if ($this->purchase_cost === $this->salvage_value) {
            return 100;
        }

        $totalDepreciation = $this->purchase_cost - $this->salvage_value;
        $currentDepreciation = $this->accumulated_depreciation;

        return min(100, ($currentDepreciation / $totalDepreciation) * 100);
    }

    /**
     * Get the formatted depreciation progress percentage.
     *
     * @return string
     */
    public function getFormattedDepreciationProgressPercentageAttribute(): string
    {
        return number_format($this->depreciation_progress_percentage, 2) . '%';
    }

    /**
     * Scope a query to only include active assets.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include disposed assets.
     */
    public function scopeDisposed($query)
    {
        return $query->where('status', 'disposed');
    }

    /**
     * Scope a query to only include assets under maintenance.
     */
    public function scopeUnderMaintenance($query)
    {
        return $query->where('status', 'maintenance');
    }

    /**
     * Scope a query to only include retired assets.
     */
    public function scopeRetired($query)
    {
        return $query->where('status', 'retired');
    }

    /**
     * Scope a query to only include assets in storage.
     */
    public function scopeInStorage($query)
    {
        return $query->where('status', 'storage');
    }

    /**
     * Scope a query to only include assets of a specific category.
     */
    public function scopeOfCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope a query to only include assets assigned to a specific employee.
     */
    public function scopeAssignedTo($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Scope a query to only include assets assigned to any employee.
     */
    public function scopeAssigned($query)
    {
        return $query->whereNotNull('employee_id');
    }

    /**
     * Scope a query to only include assets not assigned to any employee.
     */
    public function scopeUnassigned($query)
    {
        return $query->whereNull('employee_id');
    }

    /**
     * Scope a query to only include assets in a specific location.
     */
    public function scopeInLocation($query, $location)
    {
        return $query->where('location', $location);
    }

    /**
     * Scope a query to only include assets in a specific department.
     */
    public function scopeInDepartment($query, $department)
    {
        return $query->where('department', $department);
    }

    /**
     * Scope a query to only include assets in a specific condition.
     */
    public function scopeInCondition($query, $condition)
    {
        return $query->where('condition', $condition);
    }

    /**
     * Scope a query to only include assets with a specific depreciation method.
     */
    public function scopeWithDepreciationMethod($query, $method)
    {
        return $query->where('depreciation_method', $method);
    }

    /**
     * Scope a query to only include assets under warranty.
     */
    public function scopeUnderWarranty($query)
    {
        return $query->where('warranty_expiry', '>', now());
    }

    /**
     * Scope a query to only include assets with expired warranty.
     */
    public function scopeWarrantyExpired($query)
    {
        return $query->where('warranty_expiry', '<', now());
    }

    /**
     * Scope a query to only include assets without warranty.
     */
    public function scopeNoWarranty($query)
    {
        return $query->whereNull('warranty_expiry');
    }

    /**
     * Scope a query to only include assets with a purchase date within a specific date range.
     */
    public function scopePurchaseDateBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('purchase_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include assets with a warranty expiry within a specific date range.
     */
    public function scopeWarrantyExpiryBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('warranty_expiry', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include assets with a purchase cost greater than a specific value.
     */
    public function scopeWithPurchaseCostGreaterThan($query, $cost)
    {
        return $query->where('purchase_cost', '>', $cost);
    }

    /**
     * Scope a query to only include assets with a purchase cost less than a specific value.
     */
    public function scopeWithPurchaseCostLessThan($query, $cost)
    {
        return $query->where('purchase_cost', '<', $cost);
    }

    /**
     * Scope a query to only include assets with a purchase cost between two values.
     */
    public function scopeWithPurchaseCostBetween($query, $min, $max)
    {
        return $query->whereBetween('purchase_cost', [$min, $max]);
    }

    /**
     * Scope a query to only include assets with a current book value greater than a specific value.
     */
    public function scopeWithCurrentBookValueGreaterThan($query, $value)
    {
        return $query->where('current_book_value', '>', $value);
    }

    /**
     * Scope a query to only include assets with a current book value less than a specific value.
     */
    public function scopeWithCurrentBookValueLessThan($query, $value)
    {
        return $query->where('current_book_value', '<', $value);
    }

    /**
     * Scope a query to only include assets with a current book value between two values.
     */
    public function scopeWithCurrentBookValueBetween($query, $min, $max)
    {
        return $query->whereBetween('current_book_value', [$min, $max]);
    }

    /**
     * Scope a query to only include assets that are fully depreciated.
     */
    public function scopeFullyDepreciated($query)
    {
        return $query->whereColumn('current_book_value', '<=', 'salvage_value');
    }

    /**
     * Scope a query to only include assets that are not fully depreciated.
     */
    public function scopeNotFullyDepreciated($query)
    {
        return $query->whereColumn('current_book_value', '>', 'salvage_value');
    }

    /**
     * Scope a query to only include assets created by a specific user.
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    /**
     * Scope a query to only include assets updated by a specific user.
     */
    public function scopeUpdatedBy($query, $userId)
    {
        return $query->where('updated_by', $userId);
    }

    /**
     * Scope a query to only include assets with a name containing a specific string.
     */
    public function scopeWithNameContaining($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    /**
     * Scope a query to only include assets with a description containing a specific string.
     */
    public function scopeWithDescriptionContaining($query, $description)
    {
        return $query->where('description', 'like', '%' . $description . '%');
    }

    /**
     * Scope a query to only include assets with a specific supplier.
     */
    public function scopeFromSupplier($query, $supplier)
    {
        return $query->where('supplier', $supplier);
    }

    /**
     * Scope a query to only include assets with a supplier containing a specific string.
     */
    public function scopeWithSupplierContaining($query, $supplier)
    {
        return $query->where('supplier', 'like', '%' . $supplier . '%');
    }

    /**
     * Scope a query to only include assets with a specific serial number.
     */
    public function scopeWithSerialNumber($query, $serialNumber)
    {
        return $query->where('serial_number', $serialNumber);
    }

    /**
     * Scope a query to only include assets with a serial number containing a specific string.
     */
    public function scopeWithSerialNumberContaining($query, $serialNumber)
    {
        return $query->where('serial_number', 'like', '%' . $serialNumber . '%');
    }

    /**
     * Scope a query to only include assets with a specific model.
     */
    public function scopeOfModel($query, $model)
    {
        return $query->where('model', $model);
    }

    /**
     * Scope a query to only include assets with a model containing a specific string.
     */
    public function scopeWithModelContaining($query, $model)
    {
        return $query->where('model', 'like', '%' . $model . '%');
    }

    /**
     * Scope a query to only include assets with a specific manufacturer.
     */
    public function scopeFromManufacturer($query, $manufacturer)
    {
        return $query->where('manufacturer', $manufacturer);
    }

    /**
     * Scope a query to only include assets with a manufacturer containing a specific string.
     */
    public function scopeWithManufacturerContaining($query, $manufacturer)
    {
        return $query->where('manufacturer', 'like', '%' . $manufacturer . '%');
    }

    /**
     * Scope a query to only include assets with notes containing a specific string.
     */
    public function scopeWithNotesContaining($query, $notes)
    {
        return $query->where('notes', 'like', '%' . $notes . '%');
    }

    /**
     * Scope a query to only include assets with images.
     */
    public function scopeWithImages($query)
    {
        return $query->whereNotNull('images');
    }

    /**
     * Scope a query to only include assets without images.
     */
    public function scopeWithoutImages($query)
    {
        return $query->whereNull('images');
    }

    /**
     * Scope a query to only include assets with documents.
     */
    public function scopeWithDocuments($query)
    {
        return $query->whereNotNull('documents');
    }

    /**
     * Scope a query to only include assets without documents.
     */
    public function scopeWithoutDocuments($query)
    {
        return $query->whereNull('documents');
    }

    /**
     * Scope a query to only include assets with a specific asset code.
     */
    public function scopeWithAssetCode($query, $assetCode)
    {
        return $query->where('asset_code', $assetCode);
    }

    /**
     * Scope a query to only include assets with an asset code containing a specific string.
     */
    public function scopeWithAssetCodeContaining($query, $assetCode)
    {
        return $query->where('asset_code', 'like', '%' . $assetCode . '%');
    }

    /**
     * Scope a query to only include assets with a next depreciation date within a specific date range.
     */
    public function scopeNextDepreciationDateBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('next_depreciation_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include assets with a next depreciation date before a specific date.
     */
    public function scopeNextDepreciationDateBefore($query, $date)
    {
        return $query->where('next_depreciation_date', '<', $date);
    }

    /**
     * Scope a query to only include assets with a next depreciation date after a specific date.
     */
    public function scopeNextDepreciationDateAfter($query, $date)
    {
        return $query->where('next_depreciation_date', '>', $date);
    }

    /**
     * Scope a query to only include assets with a last depreciation date within a specific date range.
     */
    public function scopeLastDepreciationDateBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('last_depreciation_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include assets with a last depreciation date before a specific date.
     */
    public function scopeLastDepreciationDateBefore($query, $date)
    {
        return $query->where('last_depreciation_date', '<', $date);
    }

    /**
     * Scope a query to only include assets with a last depreciation date after a specific date.
     */
    public function scopeLastDepreciationDateAfter($query, $date)
    {
        return $query->where('last_depreciation_date', '>', $date);
    }

    /**
     * Scope a query to only include assets with a disposal date within a specific date range.
     */
    public function scopeDisposalDateBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('disposal_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include assets with a disposal date before a specific date.
     */
    public function scopeDisposalDateBefore($query, $date)
    {
        return $query->where('disposal_date', '<', $date);
    }

    /**
     * Scope a query to only include assets with a disposal date after a specific date.
     */
    public function scopeDisposalDateAfter($query, $date)
    {
        return $query->where('disposal_date', '>', $date);
    }

    /**
     * Scope a query to only include assets with a specific disposal type.
     */
    public function scopeWithDisposalType($query, $type)
    {
        return $query->where('disposal_type', $type);
    }

    /**
     * Scope a query to only include assets with a disposal amount greater than a specific value.
     */
    public function scopeWithDisposalAmountGreaterThan($query, $amount)
    {
        return $query->where('disposal_amount', '>', $amount);
    }

    /**
     * Scope a query to only include assets with a disposal amount less than a specific value.
     */
    public function scopeWithDisposalAmountLessThan($query, $amount)
    {
        return $query->where('disposal_amount', '<', $amount);
    }

    /**
     * Scope a query to only include assets with a disposal amount between two values.
     */
    public function scopeWithDisposalAmountBetween($query, $min, $max)
    {
        return $query->whereBetween('disposal_amount', [$min, $max]);
    }
}
