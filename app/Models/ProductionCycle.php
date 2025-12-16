<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductionCycle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'farm_id',
        'cycle_name',
        'cycle_number',
        'production_type',
        'start_date',
        'expected_end_date',
        'actual_end_date',
        'status',
        'total_batches',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'expected_end_date' => 'date',
        'actual_end_date' => 'date',
    ];

    // Relationships
    public function farm()
    {
        return $this->belongsTo(PoultryFarm::class);
    }

    public function batches()
    {
        return $this->hasMany(PoultryBatch::class, 'cycle_id');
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

    public function scopeBroiler($query)
    {
        return $query->where('production_type', 'broiler');
    }

    public function scopeLayer($query)
    {
        return $query->where('production_type', 'layer');
    }

    // Accessors
    public function getDurationDaysAttribute()
    {
        $endDate = $this->actual_end_date ?? $this->expected_end_date ?? now();
        return $this->start_date->diffInDays($endDate);
    }

    public function getTotalBirdsAttribute()
    {
        return $this->batches()->sum('initial_quantity');
    }

    public function getCurrentBirdsAttribute()
    {
        return $this->batches()->sum('current_quantity');
    }

    public function getAverageMortalityRateAttribute()
    {
        return $this->batches()->avg('mortality_rate');
    }

    // Business Logic
    public function completeCycle()
    {
        $this->status = 'completed';
        $this->actual_end_date = now();
        $this->save();
    }

    public function getTotalRevenue()
    {
        // Sum of all sales from this cycle's batches
        return $this->batches()
            ->join('order_items', 'poultry_batches.id', '=', 'order_items.batch_id')
            ->sum('order_items.line_total');
    }

    public function getTotalCosts()
    {
        return $this->batches()
            ->join('batch_costs', 'poultry_batches.id', '=', 'batch_costs.batch_id')
            ->sum('batch_costs.total_cost');
    }

    public function getProfitability()
    {
        $revenue = $this->getTotalRevenue();
        $costs = $this->getTotalCosts();
        return [
            'revenue' => $revenue,
            'costs' => $costs,
            'profit' => $revenue - $costs,
            'margin' => $revenue > 0 ? round((($revenue - $costs) / $revenue) * 100, 2) : 0,
        ];
    }
}
