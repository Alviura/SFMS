<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_type',
        'product_description',
        'batch_id',
        'inventory_id',
        'quantity',
        'unit_of_measure',
        'unit_price',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'line_total',
        'quantity_fulfilled',
        'fulfillment_status',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'line_total' => 'decimal:2',
        'quantity_fulfilled' => 'decimal:2',
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(PoultryOrder::class);
    }

    public function batch()
    {
        return $this->belongsTo(PoultryBatch::class);
    }

    public function inventory()
    {
        return $this->belongsTo(PoultryInventory::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('fulfillment_status', 'pending');
    }

    public function scopeFulfilled($query)
    {
        return $query->where('fulfillment_status', 'complete');
    }

    public function scopePartial($query)
    {
        return $query->where('fulfillment_status', 'partial');
    }

    // Accessors
    public function getRemainingQuantityAttribute()
    {
        return $this->quantity - $this->quantity_fulfilled;
    }

    public function getFulfillmentRateAttribute()
    {
        return $this->quantity > 0 
            ? round(($this->quantity_fulfilled / $this->quantity) * 100, 2) 
            : 0;
    }

    // Business Logic
    public function calculateLineTotal()
    {
        $this->subtotal = $this->quantity * $this->unit_price;
        $this->line_total = $this->subtotal + $this->tax_amount - $this->discount_amount;
        $this->save();
    }

    public function fulfill($quantity)
    {
        if ($quantity > $this->remaining_quantity) {
            throw new \Exception("Cannot fulfill more than remaining quantity");
        }

        $this->quantity_fulfilled += $quantity;
        
        if ($this->quantity_fulfilled >= $this->quantity) {
            $this->fulfillment_status = 'complete';
        } elseif ($this->quantity_fulfilled > 0) {
            $this->fulfillment_status = 'partial';
        }
        
        $this->save();
    }

    public function isFullyFulfilled()
    {
        return $this->fulfillment_status === 'complete';
    }
}
