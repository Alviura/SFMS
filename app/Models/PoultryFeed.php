<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoultryFeed extends Model
{
    use HasFactory;

    protected $fillable = [
        'feed_name',
        'feed_code',
        'feed_type',
        'category',
        'manufacturer',
        'ingredients',
        'protein_percent',
        'energy_kcal_kg',
        'unit_of_measure',
        'unit_cost',
        'reorder_level',
        'recommended_age_from',
        'recommended_age_to',
        'description',
        'status',
    ];

    protected $casts = [
        'protein_percent' => 'decimal:2',
        'energy_kcal_kg' => 'decimal:2',
        'unit_cost' => 'decimal:2',
    ];

    // Relationships
    public function issuances()
    {
        return $this->hasMany(FeedIssuance::class, 'feed_id');
    }

    public function inventory()
    {
        return $this->hasMany(PoultryInventory::class, 'item_id')
                    ->where('category', 'feed');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeStarter($query)
    {
        return $query->where('feed_type', 'starter');
    }

    public function scopeGrower($query)
    {
        return $query->where('feed_type', 'grower');
    }

    public function scopeFinisher($query)
    {
        return $query->where('feed_type', 'finisher');
    }

    public function scopeLayer($query)
    {
        return $query->where('feed_type', 'layer');
    }

    public function scopeBroiler($query)
    {
        return $query->whereIn('category', ['broiler_starter', 'broiler_grower', 'broiler_finisher']);
    }

    // Accessors
    public function getTotalStockAttribute()
    {
        return $this->inventory()->sum('quantity_in_stock');
    }

    public function getTotalValueAttribute()
    {
        return $this->inventory()->sum('total_value');
    }

    public function isLowStock()
    {
        return $this->total_stock <= $this->reorder_level;
    }

    public function getAgeRangeAttribute()
    {
        return "{$this->recommended_age_from}-{$this->recommended_age_to} days";
    }
}
