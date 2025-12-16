<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoultryInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'order_id',
        'customer_id',
        'invoice_date',
        'due_date',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'amount_paid',
        'balance_due',
        'payment_status',
        'payment_method',
        'tax_inclusive',
        'tax_rate',
        'invoice_status',
        'generated_by',
        'approved_by',
        'notes',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'balance_due' => 'decimal:2',
        'tax_inclusive' => 'boolean',
        'tax_rate' => 'decimal:2',
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(PoultryOrder::class);
    }

    public function customer()
    {
        return $this->belongsTo(PoultryCustomer::class);
    }

    public function payments()
    {
        return $this->hasMany(PoultryPayment::class, 'invoice_id');
    }

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopeUnpaid($query)
    {
        return $query->whereIn('payment_status', ['unpaid', 'partial']);
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', today())
                     ->whereIn('payment_status', ['unpaid', 'partial']);
    }

    public function scopeDraft($query)
    {
        return $query->where('invoice_status', 'draft');
    }

    public function scopeSent($query)
    {
        return $query->where('invoice_status', 'sent');
    }

    // Accessors
    public function isOverdue()
    {
        return $this->due_date < today() && $this->payment_status !== 'paid';
    }

    public function getDaysOverdueAttribute()
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        return today()->diffInDays($this->due_date);
    }

    // Business Logic
    public function recordPayment($amount)
    {
        $this->amount_paid += $amount;
        $this->balance_due = $this->total_amount - $this->amount_paid;
        
        if ($this->balance_due <= 0) {
            $this->payment_status = 'paid';
            $this->balance_due = 0;
            $this->invoice_status = 'paid';
        } elseif ($this->amount_paid > 0) {
            $this->payment_status = 'partial';
        }
        
        $this->save();
    }

    public function markAsSent()
    {
        $this->invoice_status = 'sent';
        $this->save();
    }

    public function cancel($reason = null)
    {
        $this->invoice_status = 'cancelled';
        if ($reason) {
            $this->notes = ($this->notes ? $this->notes . ' | ' : '') . "Cancelled: $reason";
        }
        $this->save();
    }
}
