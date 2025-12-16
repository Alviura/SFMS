<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetCategory extends Model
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
        'parent_id',
        'depreciation_method',
        'useful_life',
        'depreciation_rate',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'useful_life' => 'integer',
        'depreciation_rate' => 'decimal:2',
    ];

    /**
     * Get the assets for the category.
     */
    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class, 'category_id');
    }

    /**
     * Get the parent category.
     */
    public function parent()
    {
        return $this->belongsTo(AssetCategory::class, 'parent_id');
    }

    /**
     * Get the child categories.
     */
    public function children()
    {
        return $this->hasMany(AssetCategory::class, 'parent_id');
    }

    /**
     * Get the user who created the category.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the category.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the formatted depreciation rate.
     *
     * @return string
     */
    public function getFormattedDepreciationRateAttribute(): string
    {
        return number_format($this->depreciation_rate, 2) . '%';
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
     * Get the parent category name.
     *
     * @return string|null
     */
    public function getParentNameAttribute(): ?string
    {
        return $this->parent ? $this->parent->name : null;
    }

    /**
     * Check if the category has a parent.
     *
     * @return bool
     */
    public function hasParent(): bool
    {
        return $this->parent_id !== null;
    }

    /**
     * Check if the category has children.
     *
     * @return bool
     */
    public function hasChildren(): bool
    {
        return $this->children()->count() > 0;
    }

    /**
     * Get the asset count.
     *
     * @return int
     */
    public function getAssetCountAttribute(): int
    {
        return $this->assets()->count();
    }

    /**
     * Scope a query to only include top-level categories.
     */
    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope a query to only include categories with a specific parent.
     */
    public function scopeWithParent($query, $parentId)
    {
        return $query->where('parent_id', $parentId);
    }

    /**
     * Scope a query to only include categories with a specific depreciation method.
     */
    public function scopeWithDepreciationMethod($query, $method)
    {
        return $query->where('depreciation_method', $method);
    }

    /**
     * Scope a query to only include categories with a useful life greater than a specific value.
     */
    public function scopeWithUsefulLifeGreaterThan($query, $years)
    {
        return $query->where('useful_life', '>', $years);
    }

    /**
     * Scope a query to only include categories with a useful life less than a specific value.
     */
    public function scopeWithUsefulLifeLessThan($query, $years)
    {
        return $query->where('useful_life', '<', $years);
    }

    /**
     * Scope a query to only include categories with a useful life between two values.
     */
    public function scopeWithUsefulLifeBetween($query, $min, $max)
    {
        return $query->whereBetween('useful_life', [$min, $max]);
    }

    /**
     * Scope a query to only include categories with a depreciation rate greater than a specific value.
     */
    public function scopeWithDepreciationRateGreaterThan($query, $rate)
    {
        return $query->where('depreciation_rate', '>', $rate);
    }

    /**
     * Scope a query to only include categories with a depreciation rate less than a specific value.
     */
    public function scopeWithDepreciationRateLessThan($query, $rate)
    {
        return $query->where('depreciation_rate', '<', $rate);
    }

    /**
     * Scope a query to only include categories with a depreciation rate between two values.
     */
    public function scopeWithDepreciationRateBetween($query, $min, $max)
    {
        return $query->whereBetween('depreciation_rate', [$min, $max]);
    }

    /**
     * Scope a query to only include categories created by a specific user.
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    /**
     * Scope a query to only include categories updated by a specific user.
     */
    public function scopeUpdatedBy($query, $userId)
    {
        return $query->where('updated_by', $userId);
    }

    /**
     * Scope a query to only include categories with a name containing a specific string.
     */
    public function scopeWithNameContaining($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    /**
     * Scope a query to only include categories with a description containing a specific string.
     */
    public function scopeWithDescriptionContaining($query, $description)
    {
        return $query->where('description', 'like', '%' . $description . '%');
    }

    /**
     * Scope a query to only include categories with assets.
     */
    public function scopeWithAssets($query)
    {
        return $query->has('assets');
    }

    /**
     * Scope a query to only include categories without assets.
     */
    public function scopeWithoutAssets($query)
    {
        return $query->doesntHave('assets');
    }

    /**
     * Scope a query to only include categories with children.
     */
    public function scopeWithChildren($query)
    {
        return $query->has('children');
    }

    /**
     * Scope a query to only include categories without children.
     */
    public function scopeWithoutChildren($query)
    {
        return $query->doesntHave('children');
    }
}
