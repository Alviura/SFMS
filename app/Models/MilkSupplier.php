<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MilkSupplier extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'supplier_id',
        'name',
        'contact_person',
        'phone',
        'email',
        'address',
        'location',
        'daily_capacity',
        'rate_per_liter',
        'is_active',
        'bank_name',
        'bank_account_number',
        'payment_method',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'daily_capacity' => 'decimal:2',
        'rate_per_liter' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get the milk collections for this supplier.
     */
    public function milkCollections(): HasMany
    {
        return $this->hasMany(MilkCollection::class, 'supplier_id');
    }

    /**
     * Get the payments for this supplier.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(SupplierPayment::class, 'supplier_id');
    }

    /**
     * Get the full name of the supplier (name + contact person).
     *
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return $this->contact_person ? "{$this->name} ({$this->contact_person})" : $this->name;
    }

    /**
     * Get the total milk supplied by this supplier.
     *
     * @return float
     */
    public function getTotalMilkSuppliedAttribute(): float
    {
        return $this->milkCollections()->sum('quantity');
    }

    /**
     * Get the total amount paid to this supplier.
     *
     * @return float
     */
    public function getTotalAmountPaidAttribute(): float
    {
        return $this->payments()->sum('amount');
    }

    /**
     * Get the total amount due to this supplier.
     *
     * @return float
     */
    public function getTotalAmountDueAttribute(): float
    {
        $totalValue = $this->milkCollections()->sum('total_value');
        $totalPaid = $this->payments()->sum('amount');
        return $totalValue - $totalPaid;
    }

    /**
     * Scope a query to only include active suppliers.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive suppliers.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope a query to only include suppliers from a specific location.
     */
    public function scopeFromLocation($query, $location)
    {
        return $query->where('location', $location);
    }

    /**
     * Scope a query to only include suppliers with outstanding payments.
     */
    public function scopeWithOutstandingPayments($query)
    {
        return $query->whereHas('milkCollections', function ($query) {
            $query->whereRaw('total_value > (SELECT COALESCE(SUM(amount), 0) FROM supplier_payments WHERE supplier_payments.milk_collection_id = milk_collections.id)');
        });
    }
}
