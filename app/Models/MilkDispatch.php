<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MilkDispatch extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tank_id',
        'user_id',
        'quantity',
        'destination',
        'transporter_name',
        'transporter_contact',
        'vehicle_number',
        'price_per_liter',
        'total_price',
        'payment_status',
        'amount_paid',
        'dispatch_date',
        'dispatch_time',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'decimal:2',
        'price_per_liter' => 'decimal:2',
        'total_price' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'dispatch_date' => 'date',
        'dispatch_time' => 'datetime:H:i',
    ];

    /**
     * Get the storage tank that the milk was dispatched from.
     */
    public function tank(): BelongsTo
    {
        return $this->belongsTo(MilkStorage::class, 'tank_id');
    }

    /**
     * Alias for the tank() method to maintain compatibility with views.
     */
    public function milkStorage(): BelongsTo
    {
        return $this->tank();
    }

    /**
     * Get the user that created the dispatch record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the balance due for this dispatch.
     *
     * @return float
     */
    public function getBalanceDueAttribute(): float
    {
        return $this->total_price - $this->amount_paid;
    }

    /**
     * Check if the dispatch is fully paid.
     *
     * @return bool
     */
    public function getIsFullyPaidAttribute(): bool
    {
        return $this->payment_status === 'paid' || $this->balance_due <= 0;
    }

    /**
     * Scope a query to only include dispatches with a specific payment status.
     */
    public function scopeWithPaymentStatus($query, $status)
    {
        return $query->where('payment_status', $status);
    }

    /**
     * Scope a query to only include dispatches from a specific date.
     */
    public function scopeDate($query, $date)
    {
        return $query->where('dispatch_date', $date);
    }

    /**
     * Scope a query to only include dispatches from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('dispatch_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include dispatches to a specific destination.
     */
    public function scopeToDestination($query, $destination)
    {
        return $query->where('destination', $destination);
    }

    /**
     * Scope a query to only include dispatches with outstanding payments.
     */
    public function scopeWithOutstandingPayment($query)
    {
        return $query->where('payment_status', '!=', 'paid')
            ->whereRaw('total_price > amount_paid');
    }
}
