<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoultryInventory extends Model
{
    use HasFactory;

    protected $table = 'poultry_inventory';

    protected $fillable = [
        'warehouse_id',
        'item_code',
        'item_name',
        'category',
        'current_quantity',
        'unit_of_measure',
        'reorder_level',
        'reorder_quantity',
        'unit_cost',
        'total_value',
        'valuation_method',
        'supplier_name',
        'supplier_contact',
        'batch_number',
        'manufacture_date',
        'expiry_date',
        'status',
        'storage_location',
        'storage_conditions',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'manufacture_date' => 'date',
        'expiry_date' => 'date',
        'current_quantity' => 'decimal:2',
        'reorder_level' => 'decimal:2',
        'reorder_quantity' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'total_value' => 'decimal:2',
    ];

    // Relationships
    public function warehouse()
    {
        return $this->belongsTo(PoultryWarehouse::class);
    }

    public function transactions()
    {
        return $this->hasMany(InventoryTransaction::class, 'inventory_id');
    }

    public function feed()
    {
        return $this->belongsTo(PoultryFeed::class, 'item_id')->where('category', 'feed');
    }

    // Scopes
    public function scopeLowStock($query)
    {
        return $query->whereRaw('current_quantity <= reorder_level');
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('current_quantity', '<=', 0);
    }

    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->where('expiry_date', '<=', now()->addDays($days))
                     ->where('expiry_date', '>=', now());
    }

    public function scopeFeed($query)
    {
        return $query->where('category', 'feed');
    }

    public function scopeMedicine($query)
    {
        return $query->where('category', 'medicine');
    }

    public function scopeEquipment($query)
    {
        return $query->where('category', 'equipment');
    }

    public function scopeEggs($query)
    {
        return $query->where('category', 'eggs');
    }

    // Accessors
    public function isLowStock()
    {
        return $this->current_quantity <= $this->reorder_level;
    }

    public function isExpiringSoon($days = 30)
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date <= now()->addDays($days) && $this->expiry_date >= now();
    }

    public function isExpired()
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date < now();
    }

    public function getDaysToExpiryAttribute()
    {
        if (!$this->expiry_date) {
            return null;
        }
        return now()->diffInDays($this->expiry_date, false);
    }

    // Business Logic
    public function updateStock($quantity, $unitCost = null)
    {
        $this->current_quantity += $quantity;
        
        if ($unitCost) {
            $this->unit_cost = $unitCost;
        }
        
        $this->total_value = $this->current_quantity * $this->unit_cost;
        $this->save();
    }

    public function reduceStock($quantity)
    {
        if ($quantity > $this->current_quantity) {
            throw new \Exception("Insufficient stock. Available: {$this->current_quantity}, Requested: {$quantity}");
        }
        
        $this->current_quantity -= $quantity;
        $this->total_value = $this->current_quantity * $this->unit_cost;
        $this->save();
    }

    public function calculateValue()
    {
        $this->total_value = $this->current_quantity * $this->unit_cost;
        $this->save();
    }
}
