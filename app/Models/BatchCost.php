<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchCost extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'cost_date',
        'chick_cost',
        'feed_cost',
        'medication_cost',
        'vaccination_cost',
        'labor_cost',
        'utilities_cost',
        'equipment_depreciation',
        'building_depreciation',
        'maintenance_cost',
        'transport_cost',
        'other_overhead',
        'total_direct_cost',
        'total_overhead_cost',
        'total_cost',
        'cost_per_bird',
        'cost_per_kg',
        'calculated_by',
        'notes',
    ];

    protected $casts = [
        'cost_date' => 'date',
        'chick_cost' => 'decimal:2',
        'feed_cost' => 'decimal:2',
        'medication_cost' => 'decimal:2',
        'vaccination_cost' => 'decimal:2',
        'labor_cost' => 'decimal:2',
        'utilities_cost' => 'decimal:2',
        'equipment_depreciation' => 'decimal:2',
        'building_depreciation' => ' decimal:2',
        'maintenance_cost' => 'decimal:2',
        'transport_cost' => 'decimal:2',
        'other_overhead' => 'decimal:2',
        'total_direct_cost' => 'decimal:2',
        'total_overhead_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'cost_per_bird' => 'decimal:2',
        'cost_per_kg' => 'decimal:2',
    ];

    // Relationships
    public function batch()
    {
        return $this->belongsTo(PoultryBatch::class);
    }

    public function calculator()
    {
        return $this->belongsTo(User::class, 'calculated_by');
    }

    // Scopes
    public function scopeLatest($query)
    {
        return $query->orderBy('cost_date', 'desc');
    }

    public function scopeForPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('cost_date', [$startDate, $endDate]);
    }

    // Accessors
    public function getDirectCostPercentageAttribute()
    {
        return $this->total_cost > 0 
            ? round(($this->total_direct_cost / $this->total_cost) * 100, 2) 
            : 0;
    }

    public function getOverheadPercentageAttribute()
    {
        return $this->total_cost > 0 
            ? round(($this->total_overhead_cost / $this->total_cost) * 100, 2) 
            : 0;
    }

    public function getFeedCostPercentageAttribute()
    {
        return $this->total_cost > 0 
            ? round(($this->feed_cost / $this->total_cost) * 100, 2) 
            : 0;
    }

    // Business Logic
    public function calculateTotals()
    {
        // Calculate total direct costs
        $this->total_direct_cost = $this->chick_cost + 
                                   $this->feed_cost + 
                                   $this->medication_cost + 
                                   $this->vaccination_cost;

        // Calculate total overhead costs
        $this->total_overhead_cost = $this->labor_cost + 
                                     $this->utilities_cost + 
                                     $this->equipment_depreciation + 
                                     $this->building_depreciation + 
                                     $this->maintenance_cost + 
                                     $this->transport_cost + 
                                     $this->other_overhead;

        // Calculate total cost
        $this->total_cost = $this->total_direct_cost + $this->total_overhead_cost;

        $this->save();
    }

    public function calculatePerUnitCosts()
    {
        $batch = $this->batch;
        
        if ($batch) {
            // Cost per bird
            if ($batch->current_quantity > 0) {
                $this->cost_per_bird = round($this->total_cost / $batch->current_quantity, 2);
            }

            // Cost per kg (for broilers)
            if ($batch->batch_type === 'broiler') {
                $totalWeight = $batch->dailyRecords()->sum('average_weight_grams') / 1000; // Convert to kg
                if ($totalWeight > 0) {
                    $this->cost_per_kg = round($this->total_cost / $totalWeight, 2);
                }
            }

            $this->save();
        }
    }

    public static function calculateForBatch($batchId, $date = null)
    {
        $batch = PoultryBatch::findOrFail($batchId);
        $date = $date ?? now();

        $batchCost = self::firstOrNew([
            'batch_id' => $batchId,
            'cost_date' => $date,
        ]);

        // Calculate chick cost
        $batchCost->chick_cost = $batch->total_chick_cost ?? 0;

        // Calculate feed cost
        $batchCost->feed_cost = $batch->feedIssuances()->sum('total_cost');

        // Calculate medication and vaccination costs
        $batchCost->medication_cost = $batch->healthRecords()
            ->where('record_type', '!=', 'vaccination')
            ->sum('treatment_cost');
        
        $batchCost->vaccination_cost = $batch->vaccinationSchedules()->sum('total_cost');

        // Calculate totals
        $batchCost->calculateTotals();
        $batchCost->calculatePerUnitCosts();

        return $batchCost;
    }

    public function getCostBreakdown()
    {
        return [
            'Direct Costs' => [
                'Chicks' => $this->chick_cost,
                'Feed' => $this->feed_cost,
                'Medication' => $this->medication_cost,
                'Vaccination' => $this->vaccination_cost,
                'Total' => $this->total_direct_cost,
            ],
            'Overhead Costs' => [
                'Labor' => $this->labor_cost,
                'Utilities' => $this->utilities_cost,
                'Equipment Depreciation' => $this->equipment_depreciation,
                'Building Depreciation' => $this->building_depreciation,
                'Maintenance' => $this->maintenance_cost,
                'Transport' => $this->transport_cost,
                'Other' => $this->other_overhead,
                'Total' => $this->total_overhead_cost,
            ],
            'Grand Total' => $this->total_cost,
            'Per Unit Costs' => [
                'Cost per Bird' => $this->cost_per_bird,
                'Cost per Kg' => $this->cost_per_kg,
            ],
        ];
    }
}
