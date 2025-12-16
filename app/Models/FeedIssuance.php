<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeedIssuance extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'feed_id',
        'warehouse_id',
        'issuance_date',
        'quantity_kg',
        'unit_cost',
        'total_cost',
        'purpose',
        'issued_by',
        'received_by',
        'notes',
    ];

    protected $casts = [
        'issuance_date' => 'date',
        'quantity_kg' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    // Relationships
    public function batch()
    {
        return $this->belongsTo(PoultryBatch::class);
    }

    public function feed()
    {
        return $this->belongsTo(PoultryFeed::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(PoultryWarehouse::class);
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('issuance_date', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('issuance_date', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('issuance_date', now()->month)
                     ->whereYear('issuance_date', now()->year);
    }

    // Business Logic
    public function calculateCost()
    {
        if ($this->feed) {
            $this->unit_cost = $this->feed->unit_cost;
            $this->total_cost = $this->quantity_kg * $this->unit_cost;
            $this->save();
        }
    }

    public static function getTotalFeedCostForBatch($batchId, $startDate = null, $endDate = null)
    {
        $query = self::where('batch_id', $batchId);
        
        if ($startDate) {
            $query->where('issuance_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('issuance_date', '<=', $endDate);
        }
        
        return $query->sum('total_cost');
    }

    public static function getTotalFeedQuantityForBatch($batchId)
    {
        return self::where('batch_id', $batchId)->sum('quantity_kg');
    }
}
