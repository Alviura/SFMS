<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoultryPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_number',
        'customer_id',
        'invoice_id',
        'payment_date',
        'payment_amount',
        'payment_method',
        'reference_number',
        'bank_name',
        'cheque_number',
        'allocated_amount',
        'unallocated_amount',
        'payment_status',
        'received_by',
        'verified_by',
        'notes',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'payment_amount' => 'decimal:2',
        'allocated_amount' => 'decimal:2',
        'unallocated_amount' => 'decimal:2',
    ];

    // Relationships
    public function customer()
    {
        return $this->belongsTo(PoultryCustomer::class);
    }

    public function invoice()
    {
        return $this->belongsTo(PoultryInvoice::class);
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('payment_status', 'pending');
    }

    public function scopeCleared($query)
    {
        return $query->where('payment_status', 'cleared');
    }

    public function scopeBounced($query)
    {
        return $query->where('payment_status', 'bounced');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('payment_date', today());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('payment_date', now()->month)
                     ->whereYear('payment_date', now()->year);
    }

    // Accessors
    public function isFullyAllocated()
    {
        return $this->unallocated_amount <= 0;
    }

    // Business Logic
    public function allocateToInvoice($invoiceId, $amount)
    {
        if ($amount > $this->unallocated_amount) {
            throw new \Exception("Amount exceeds unallocated payment");
        }

        $invoice = PoultryInvoice::findOrFail($invoiceId);
        $invoice->recordPayment($amount);

        $this->allocated_amount += $amount;
        $this->unallocated_amount -= $amount;
        
        if (!$this->invoice_id) {
            $this->invoice_id = $invoiceId;
        }
        
        $this->save();
    }

    public function markAsCleared()
    {
        $this->payment_status = 'cleared';
        $this->save();
    }

    public function markAsBounced($reason = null)
    {
        $this->payment_status = 'bounced';
        if ($reason) {
            $this->notes = ($this->notes ? $this->notes . ' | ' : '') . "Bounced: $reason";
        }
        $this->save();

        // Reverse the payment effect on invoice if linked
        if ($this->invoice_id && $this->allocated_amount > 0) {
            $invoice = $this->invoice();
            $invoice->amount_paid -= $this->allocated_amount;
            $invoice->balance_due += $this->allocated_amount;
            $invoice->payment_status = $invoice->balance_due > 0 ? 'partial' : 'unpaid';
            $invoice->save();
        }
    }

    public function reverse($reason)
    {
        $this->payment_status = 'reversed';
        $this->notes = ($this->notes ? $this->notes . ' | ' : '') . "Reversed: $reason";
        $this->save();
    }
}
