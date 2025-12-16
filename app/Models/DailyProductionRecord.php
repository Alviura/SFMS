<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyProductionRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'record_date',
        'bird_count',
        'mortality_count',
        'culled_count',
        'mortality_reason',
        'feed_consumed_kg',
        'feed_cost',
        'water_consumed_liters',
        'average_weight_grams',
        'sample_size',
        'fcr',
        'temperature_celsius',
        'humidity_percent',
        'health_status',
        'health_notes',
        'recorded_by',
        'verified_by',
        'notes',
    ];

    protected $casts = [
        'record_date' => 'date',
        'feed_consumed_kg' => 'decimal:2',
        'feed_cost' => 'decimal:2',
        'water_consumed_liters' => 'decimal:2',
        'average_weight_grams' => 'decimal:2',
        'fcr' => 'decimal:3',
        'temperature_celsius' => 'decimal:1',
        'humidity_percent' => 'decimal:1',
    ];

    // Relationships
    public function batch()
    {
        return $this->belongsTo(PoultryBatch::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('record_date', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('record_date', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeGoodHealth($query)
    {
        return $query->where('health_status', 'good');
    }

    public function scopeWithIssues($query)
    {
        return $query->whereIn('health_status', ['fair', 'poor', 'disease_outbreak']);
    }

    // Accessors
    public function getMortalityRateAttribute()
    {
        return $this->bird_count > 0 ? round(($this->mortality_count / $this->bird_count) * 100, 2) : 0;
    }

    public function getFeedPerBirdAttribute()
    {
        return $this->bird_count > 0 ? round($this->feed_consumed_kg / $this->bird_count, 3) : 0;
    }

    public function getWaterPerBirdAttribute()
    {
        return $this->bird_count > 0 ? round($this->water_consumed_liters / $this->bird_count, 2) : 0;
    }

    // Business Logic
    public static function calculateFCR($totalFeedKg, $totalWeightGainKg)
    {
        return $totalWeightGainKg > 0 ? round($totalFeedKg / $totalWeightGainKg, 3) : 0;
    }

    public function needsAttention()
    {
        return $this->mortality_count > ($this->bird_count * 0.005) || // >0.5% daily mortality
               $this->health_status === 'disease_outbreak' ||
               ($this->fcr && $this->fcr > 2.5); // High FCR for broilers
    }
}
