<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PoultryWarehouse extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'farm_id',
        'warehouse_name',
        'warehouse_code',
        'location',
        'total_capacity',
        'current_utilization',
        'warehouse_type',
        'temperature_controlled',
        'humidity_controlled',
        'security_level',
        'manager_id',
        'status',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'temperature_controlled' => 'boolean',
        'humidity_controlled' => 'boolean',
    ];

    // Relationships
    public function farm()
    {
        return $this->belongsTo(PoultryFarm::class);
    }

    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function inventory()
    {
        return $this->hasMany(PoultryInventory::class, 'warehouse_id');
    }

    public function feedIssuances()
    {
        return $this->hasMany(FeedIssuance::class, 'warehouse_id');
    }

    public function eggCollections()
    {
        return $this->hasMany(EggCollection::class, 'stored_in_warehouse_id');
    }

    public function transactions()
    {
        return $this->hasMany(InventoryTransaction::class, 'to_warehouse_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeedStorage($query)
    {
        return $query->where('warehouse_type', 'feed_storage');
    }

    public function scopeEggStorage($query)
    {
        return $query->where('warehouse_type', 'egg_storage');
    }

    public function scopeMedicineStorage($query)
    {
        return $query->where('warehouse_type', 'medicine_storage');
    }

    // Accessors
    public function getTotalInventoryValueAttribute()
    {
        return $this->inventory()->sum('total_value');
    }

    public function getTotalItemsAttribute()
    {
        return $this->inventory()->count();
    }

    public function getCapacityAttribute()
    {
        return $this->total_capacity;
    }

    public function getCurrentStockAttribute()
    {
        return $this->inventory()->sum('current_quantity');
    }

    public function getAvailableCapacityAttribute()
    {
        return $this->total_capacity - $this->current_stock;
    }

    public function getUtilizationRateAttribute()
    {
        // Use stored utilization rate, or calculate if not set
        if ($this->current_utilization > 0) {
            return $this->current_utilization;
        }

        // Fallback calculation from inventory
        $totalQuantity = $this->inventory()->sum('current_quantity');
        return $this->total_capacity > 0 ? round(($totalQuantity / $this->total_capacity) * 100, 2) : 0;
    }

    // Business Logic
    public function hasCapacityFor($quantity)
    {
        $currentStock = $this->inventory()->sum('current_quantity');
        return ($currentStock + $quantity) <= $this->total_capacity;
    }

    public function getLowStockItems()
    {
        return $this->inventory()->whereRaw('current_quantity <= reorder_level')->get();
    }

    // Update utilization rate based on current inventory
    public function updateUtilizationRate()
    {
        $totalQuantity = $this->inventory()->sum('current_quantity');
        $utilizationRate = $this->total_capacity > 0 ? round(($totalQuantity / $this->total_capacity) * 100, 2) : 0;

        $this->update(['current_utilization' => $utilizationRate]);
        return $utilizationRate;
    }
}
