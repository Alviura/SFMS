<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_id',
        'transaction_type',
        'transaction_date',
        'quantity',
        'unit_cost',
        'total_cost',
        'quantity_before',
        'quantity_after',
        'reference_type',
        'reference_id',
        'reference_number',
        'from_warehouse_id',
        'to_warehouse_id',
        'performed_by',
        'approved_by',
        'reason',
        'notes',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'quantity' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'quantity_before' => 'decimal:2',
        'quantity_after' => 'decimal:2',
    ];

    // Relationships
    public function inventory()
    {
        return $this->belongsTo(PoultryInventory::class);
    }

    public function fromWarehouse()
    {
        return $this->belongsTo(PoultryWarehouse::class, 'from_warehouse_id');
    }

    public function toWarehouse()
    {
        return $this->belongsTo(PoultryWarehouse::class, 'to_warehouse_id');
    }

    public function performer()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopeReceipts($query)
    {
        return $query->where('transaction_type', 'receipt');
    }

    public function scopeIssuances($query)
    {
        return $query->where('transaction_type', 'issuance');
    }

    public function scopeAdjustments($query)
    {
        return $query->where('transaction_type', 'adjustment');
    }

    public function scopeTransfers($query)
    {
        return $query->where('transaction_type', 'transfer');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('transaction_date', today());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('transaction_date', now()->month)
                     ->whereYear('transaction_date', now()->year);
    }

    // Business Logic
    public static function recordReceipt($inventoryId, $quantity, $unitCost, $performedBy, $notes = null)
    {
        $inventory = PoultryInventory::findOrFail($inventoryId);
        
        return self::create([
            'inventory_id' => $inventoryId,
            'transaction_type' => 'receipt',
            'transaction_date' => now(),
            'quantity' => $quantity,
            'unit_cost' => $unitCost,
            'total_cost' => $quantity * $unitCost,
            'quantity_before' => $inventory->quantity_in_stock,
            'quantity_after' => $inventory->quantity_in_stock + $quantity,
            'performed_by' => $performedBy,
            'notes' => $notes,
        ]);
    }

    public static function recordIssuance($inventoryId, $quantity, $performedBy, $referenceType = null, $referenceId = null, $notes = null)
    {
        $inventory = PoultryInventory::findOrFail($inventoryId);
        
        return self::create([
            'inventory_id' => $inventoryId,
            'transaction_type' => 'issuance',
            'transaction_date' => now(),
            'quantity' => -$quantity,
            'unit_cost' => $inventory->unit_cost,
            'total_cost' => $quantity * $inventory->unit_cost,
            'quantity_before' => $inventory->quantity_in_stock,
            'quantity_after' => $inventory->quantity_in_stock - $quantity,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'performed_by' => $performedBy,
            'notes' => $notes,
        ]);
    }
}
