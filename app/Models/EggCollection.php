<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EggCollection extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'collection_date',
        'collection_time',
        'grade_a_count',
        'grade_b_count',
        'grade_c_count',
        'cracked_count',
        'double_yolk_count',
        'dirty_count',
        'total_eggs_collected',
        'total_weight_kg',
        'average_weight_grams',
        'production_rate_percent',
        'stored_in_warehouse_id',
        'tray_count',
        'quality_rating',
        'quality_notes',
        'collected_by',
        'verified_by',
        'notes',
    ];

    protected $casts = [
        'collection_date' => 'date',
        'collection_time' => 'datetime:H:i',
        'total_weight_kg' => 'decimal:2',
        'average_weight_grams' => 'decimal:2',
        'production_rate_percent' => 'decimal:2',
    ];

    // Relationships
    public function batch()
    {
        return $this->belongsTo(PoultryBatch::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(PoultryWarehouse::class, 'stored_in_warehouse_id');
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collected_by');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('collection_date', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('collection_date', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('collection_date', now()->month)
                     ->whereYear('collection_date', now()->year);
    }

    public function scopeGradeA($query)
    {
        return $query->where('grade_a_count', '>', 0);
    }

    // Accessors
    public function getGoodEggsCountAttribute()
    {
        return $this->grade_a_count + $this->grade_b_count + $this->grade_c_count;
    }

    public function getDefectiveEggsCountAttribute()
    {
        return $this->cracked_count + $this->dirty_count;
    }

    public function getGradeAPercentageAttribute()
    {
        return $this->total_eggs_collected > 0 
            ? round(($this->grade_a_count / $this->total_eggs_collected) * 100, 2) 
            : 0;
    }

    public function getDefectRateAttribute()
    {
        return $this->total_eggs_collected > 0 
            ? round(($this->defective_eggs_count / $this->total_eggs_collected) * 100, 2) 
            : 0;
    }

    // Business Logic
    public function calculateProductionRate($birdCount)
    {
        if ($birdCount > 0) {
            $this->production_rate_percent = round(($this->total_eggs_collected / $birdCount) * 100, 2);
            $this->save();
        }
    }

    public function calculateTrays()
    {
        // Standard egg tray holds 30 eggs
        $this->tray_count = (int) ceil($this->total_eggs_collected / 30);
        $this->save();
    }

    public function isProductionNormal()
    {
        // Normal layer production is typically 70-95%
        return $this->production_rate_percent >= 70 && $this->production_rate_percent <= 95;
    }

    public function needsQualityReview()
    {
        return $this->defect_rate > 5 || // More than 5% defective
               $this->quality_rating === 'poor' ||
               $this->grade_a_percentage < 70; // Less than 70% Grade A
    }
}
