<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PoultryCustomer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_code',
        'customer_name',
        'customer_type',
        'contact_person',
        'phone',
        'email',
        'alternative_phone',
        'physical_address',
        'city',
        'region',
        'business_registration',
        'tax_id',
        'credit_limit',
        'payment_terms_days',
        'current_balance',
        'preferred_products',
        'delivery_instructions',
        'status',
        'credit_status',
        'customer_rating',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'current_balance' => 'decimal:2',
    ];

    // Relationships
    public function orders()
    {
        return $this->hasMany(PoultryOrder::class, 'customer_id');
    }

    public function invoices()
    {
        return $this->hasMany(PoultryInvoice::class, 'customer_id');
    }

    public function payments()
    {
        return $this->hasMany(PoultryPayment::class, 'customer_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeWholesale($query)
    {
        return $query->where('customer_type', 'wholesale');
    }

    public function scopeRetail($query)
    {
        return $query->where('customer_type', 'retail');
    }

    public function scopeContract($query)
    {
        return $query->where('customer_type', 'contract');
    }

    public function scopeGoodCredit($query)
    {
        return $query->where('credit_status', 'good');
    }

    public function scopeBlocked($query)
    {
        return $query->where('credit_status', 'blocked');
    }

    // Accessors
    public function getNameAttribute()
    {
        return $this->customer_name;
    }

    public function getAddressAttribute()
    {
        return $this->physical_address;
    }

    public function getAvailableCreditAttribute()
    {
        return $this->credit_limit - $this->current_balance;
    }

    public function getCreditUtilizationAttribute()
    {
        return $this->credit_limit > 0
            ? round(($this->current_balance / $this->credit_limit) * 100, 2)
            : 0;
    }

    public function getTotalPurchasesAttribute()
    {
        return $this->orders()->sum('total_amount');
    }

    public function getTotalPaidAttribute()
    {
        return $this->payments()->sum('payment_amount');
    }

    // Business Logic
    public function hasAvailableCredit($amount)
    {
        return $this->available_credit >= $amount;
    }

    public function increaseBalance($amount)
    {
        $this->current_balance += $amount;
        $this->save();
        $this->updateCreditStatus();
    }

    public function decreaseBalance($amount)
    {
        $this->current_balance -= $amount;
        if ($this->current_balance < 0) {
            $this->current_balance = 0;
        }
        $this->save();
        $this->updateCreditStatus();
    }

    public function updateCreditStatus()
    {
        $utilization = $this->credit_utilization;
        
        if ($utilization >= 100) {
            $this->credit_status = 'blocked';
        } elseif ($utilization >= 80) {
            $this->credit_status = 'watch';
        } else {
            $this->credit_status = 'good';
        }
        
        $this->save();
    }
}
