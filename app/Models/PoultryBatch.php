<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PoultryBatch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'batch_number',
        'cycle_id',
        'farm_id',
        'house_id',
        'batch_type',
        'breed',
        'source',
        'supplier_name',
        'initial_quantity',
        'current_quantity',
        'placement_date',
        'expected_harvest_date',
        'actual_harvest_date',
        'age_at_placement',
        'chick_cost_per_unit',
        'total_chick_cost',
        'status',
        'total_mortality',
        'total_culled',
        'mortality_rate',
        'vaccination_program',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'placement_date' => 'date',
        'expected_harvest_date' => 'date',
        'actual_harvest_date' => 'date',
        'chick_cost_per_unit' => 'decimal:2',
        'total_chick_cost' => 'decimal:2',
        'mortality_rate' => 'decimal:2',
    ];

    // Relationships
    public function cycle()
    {
        return $this->belongsTo(ProductionCycle::class);
    }

    public function farm()
    {
        return $this->belongsTo(PoultryFarm::class);
    }

    public function house()
    {
        return $this->belongsTo(PoultryHouse::class);
    }

    public function dailyRecords()
    {
        return $this->hasMany(DailyProductionRecord::class, 'batch_id');
    }

    public function eggCollections()
    {
        return $this->hasMany(EggCollection::class, 'batch_id');
    }

    public function feedIssuances()
    {
        return $this->hasMany(FeedIssuance::class, 'batch_id');
    }

    public function healthRecords()
    {
        return $this->hasMany(PoultryHealthRecord::class, 'batch_id');
    }

    public function vaccinationSchedules()
    {
        return $this->hasMany(VaccinationSchedule::class, 'batch_id');
    }

    public function harvestRecords()
    {
        return $this->hasMany(HarvestRecord::class, 'batch_id');
    }

    public function costs()
    {
        return $this->hasMany(BatchCost::class, 'batch_id');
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

    public function scopeBroilers($query)
    {
        return $query->where('batch_type', 'broiler');
    }

    public function scopeLayers($query)
    {
        return $query->where('batch_type', 'layer');
    }

    // Accessors
    public function getCurrentAgeAttribute()
    {
        return $this->placement_date->diffInDays(now()) + $this->age_at_placement;
    }

    public function getSurvivalRateAttribute()
    {
        return 100 - $this->mortality_rate;
    }

    // Business Logic Methods
    public function calculateMortalityRate()
    {
        if ($this->initial_quantity > 0) {
            $this->mortality_rate = ($this->total_mortality / $this->initial_quantity) * 100;
            $this->save();
        }
    }

    public function updateCurrentQuantity()
    {
        $this->current_quantity = $this->initial_quantity - $this->total_mortality - $this->total_culled;
        $this->save();
    }

    public function getTotalFeedCost()
    {
        return $this->feedIssuances()->sum('total_cost');
    }

    public function getTotalMedicationCost()
    {
        return $this->healthRecords()->sum('treatment_cost');
    }

    public function getAverageFCR()
    {
        return $this->dailyRecords()->avg('fcr');
    }
}
