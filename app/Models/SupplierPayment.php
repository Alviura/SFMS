<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierPayment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'supplier_id',
        'milk_collection_id',
        'user_id',
        'payment_id',
        'amount',
        'payment_method',
        'reference_number',
        'payment_date',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    /**
     * Get the supplier that owns the payment.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(MilkSupplier::class, 'supplier_id');
    }

    /**
     * Get the milk collection that the payment is for.
     */
    public function milkCollection(): BelongsTo
    {
        return $this->belongsTo(MilkCollection::class, 'milk_collection_id');
    }

    /**
     * Get the user that created the payment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include payments with a specific payment method.
     */
    public function scopeWithPaymentMethod($query, $method)
    {
        return $query->where('payment_method', $method);
    }

    /**
     * Scope a query to only include payments from a specific date.
     */
    public function scopeDate($query, $date)
    {
        return $query->where('payment_date', $date);
    }

    /**
     * Scope a query to only include payments from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('payment_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include payments for a specific supplier.
     */
    public function scopeForSupplier($query, $supplierId)
    {
        return $query->where('supplier_id', $supplierId);
    }

    /**
     * Scope a query to only include payments for a specific milk collection.
     */
    public function scopeForMilkCollection($query, $milkCollectionId)
    {
        return $query->where('milk_collection_id', $milkCollectionId);
    }
}
