<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoultryHealthRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'record_date',
        'record_type',
        'disease_name',
        'disease_condition',
        'symptoms',
        'diagnosis',
        'treatment',
        'treatment_given',
        'medication_name',
        'dosage',
        'administration_method',
        'administration_route',
        'withdrawal_period_days',
        'treatment_duration_days',
        'vaccine_name',
        'vaccination_method',
        'affected_birds',
        'birds_affected',
        'birds_treated',
        'birds_culled',
        'mortality_count',
        'treatment_cost',
        'cost',
        'veterinarian_name',
        'recorded_by',
        'follow_up_required',
        'follow_up_date',
        'next_followup_date',
        'resolution_status',
        'outcome',
        'notes',
    ];

    protected $casts = [
        'record_date' => 'date',
        'follow_up_date' => 'date',
        'next_followup_date' => 'date',
        'treatment_cost' => 'decimal:2',
        'cost' => 'decimal:2',
        'follow_up_required' => 'boolean',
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

    // Scopes
    public function scopeVaccination($query)
    {
        return $query->where('record_type', 'vaccination');
    }

    public function scopeMedication($query)
    {
        return $query->where('record_type', 'medication');
    }

    public function scopeDisease($query)
    {
        return $query->where('record_type', 'disease');
    }

    public function scopeInspection($query)
    {
        return $query->where('record_type', 'inspection');
    }

    public function scopeOngoing($query)
    {
        return $query->where('resolution_status', 'ongoing');
    }

    public function scopeRequiresFollowUp($query)
    {
        return $query->where('follow_up_required', true)
                     ->where('resolution_status', '!=', 'resolved');
    }

    // Accessors
    public function getAffectedRateAttribute()
    {
        $totalBirds = $this->batch->current_quantity ?? 0;
        return $totalBirds > 0 ? round(($this->affected_birds / $totalBirds) * 100, 2) : 0;
    }

    public function getTreatmentSuccessRateAttribute()
    {
        return $this->birds_treated > 0 
            ? round((($this->birds_treated - $this->birds_culled) / $this->birds_treated) * 100, 2) 
            : 0;
    }

    // Business Logic
    public function isWithinWithdrawalPeriod()
    {
        if (!$this->withdrawal_period_days) {
            return false;
        }
        
        $withdrawalEndDate = $this->record_date->addDays($this->withdrawal_period_days);
        return now() <= $withdrawalEndDate;
    }

    public function markResolved()
    {
        $this->resolution_status = 'resolved';
        $this->follow_up_required = false;
        $this->save();
    }
}
