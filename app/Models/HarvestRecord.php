<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HarvestRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'harvest_date',
        'birds_harvested',
        'total_live_weight_kg',
        'average_weight_kg',
        'processed_weight_kg',
        'dressing_percentage',
        'grade_a_count',
        'grade_a_weight_kg',
        'grade_b_count',
        'grade_b_weight_kg',
        'grade_c_count',
        'grade_c_weight_kg',
        'rejected_count',
        'harvest_cost',
        'processing_cost',
        'supervisor_id',
        'recorded_by',
        'quality_rating',
        'quality_notes',
        'notes',
    ];

    protected $casts = [
        'harvest_date' => 'date',
        'total_live_weight_kg' => 'decimal:2',
        'average_weight_kg' => 'decimal:3',
        'processed_weight_kg' => 'decimal:2',
        'dressing_percentage' => 'decimal:2',
        'grade_a_weight_kg' => 'decimal:2',
        'grade_b_weight_kg' => 'decimal:2',
        'grade_c_weight_kg' => 'decimal:2',
        'harvest_cost' => 'decimal:2',
        'processing_cost' => 'decimal:2',
    ];

    // Relationships
    public function batch()
    {
        return $this->belongsTo(PoultryBatch::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('harvest_date', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('harvest_date', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('harvest_date', now()->month)
                     ->whereYear('harvest_date', now()->year);
    }

    public function scopeExcellentQuality($query)
    {
        return $query->where('quality_rating', 'excellent');
    }

    // Accessors
    public function getTotalGradedBirdsAttribute()
    {
        return $this->grade_a_count + $this->grade_b_count + $this->grade_c_count;
    }

    public function getGradeAPercentageAttribute()
    {
        return $this->total_graded_birds > 0 
            ? round(($this->grade_a_count / $this->total_graded_birds) * 100, 2) 
            : 0;
    }

    public function getGradeBPercentageAttribute()
    {
        return $this->total_graded_birds > 0 
            ? round(($this->grade_b_count / $this->total_graded_birds) * 100, 2) 
            : 0;
    }

    public function getRejectionRateAttribute()
    {
        return $this->birds_harvested > 0 
            ? round(($this->rejected_count / $this->birds_harvested) * 100, 2) 
            : 0;
    }

    public function getTotalCostAttribute()
    {
        return $this->harvest_cost + $this->processing_cost;
    }

    public function getCostPerKgAttribute()
    {
        return $this->processed_weight_kg > 0 
            ? round($this->total_cost / $this->processed_weight_kg, 2) 
            : 0;
    }

    public function getCostPerBirdAttribute()
    {
        return $this->birds_harvested > 0 
            ? round($this->total_cost / $this->birds_harvested, 2) 
            : 0;
    }

    // Business Logic
    public function calculateDressingPercentage()
    {
        if ($this->total_live_weight_kg > 0) {
            $this->dressing_percentage = round(($this->processed_weight_kg / $this->total_live_weight_kg) * 100, 2);
            $this->save();
        }
    }

    public function calculateAverageWeight()
    {
        if ($this->birds_harvested > 0) {
            $this->average_weight_kg = round($this->total_live_weight_kg / $this->birds_harvested, 3);
            $this->save();
        }
    }

    public function isQualityAcceptable()
    {
        return in_array($this->quality_rating, ['excellent', 'good']) && 
               $this->rejection_rate <= 5; // Max 5% rejection
    }
}
