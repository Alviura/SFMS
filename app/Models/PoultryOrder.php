<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoultryOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'order_date',
        'product_type',
        'delivery_date',
        'delivery_address',
        'delivery_instructions',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'delivery_charge',
        'total_amount',
        'payment_method',
        'payment_status',
        'amount_paid',
        'balance',
        'order_status',
        'fulfillment_status',
        'sales_person_id',
        'processed_by',
        'approved_by',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'order_date' => 'date',
        'delivery_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'delivery_charge' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'balance' => 'decimal:2',
    ];

    // Relationships
    public function customer()
    {
        return $this->belongsTo(PoultryCustomer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function invoice()
    {
        return $this->hasOne(PoultryInvoice::class, 'order_id');
    }

    public function salesPerson()
    {
        return $this->belongsTo(User::class, 'sales_person_id');
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('order_status', 'pending');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('order_status', 'confirmed');
    }

    public function scopeDelivered($query)
    {
        return $query->where('order_status', 'delivered');
    }

    public function scopeUnpaid($query)
    {
        return $query->where('payment_status', 'pending');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('order_date', today());
    }

    // Accessors
    public function isPaid()
    {
        return $this->payment_status === 'paid';
    }

    public function isFullyFulfilled()
    {
        return $this->fulfillment_status === 'complete';
    }

    // Business Logic
    public function calculateTotals()
    {
        $this->subtotal = $this->items()->sum('line_total');
        $this->total_amount = $this->subtotal + $this->tax_amount + $this->delivery_charge - $this->discount_amount;
        $this->balance = $this->total_amount - $this->amount_paid;
        $this->save();
    }

    public function recordPayment($amount)
    {
        $this->amount_paid += $amount;
        $this->balance = $this->total_amount - $this->amount_paid;
        
        if ($this->balance <= 0) {
            $this->payment_status = 'paid';
            $this->balance = 0;
        } elseif ($this->amount_paid > 0) {
            $this->payment_status = 'partial';
        }
        
        $this->save();
    }

    public function markDelivered()
    {
        $this->order_status = 'delivered';
        $this->fulfillment_status = 'complete';
        $this->save();
    }

    public function cancel($reason = null)
    {
        $this->order_status = 'cancelled';
        if ($reason) {
            $this->notes = ($this->notes ? $this->notes . ' | ' : '') . "Cancelled: $reason";
        }
        $this->save();
    }
}
