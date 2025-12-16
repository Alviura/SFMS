<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaccinationSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'vaccine_name',
        'disease_target',
        'vaccination_date',
        'age_in_days',
        'vaccine_type',
        'vaccine_manufacturer',
        'vaccine_batch_number',
        'vaccine_expiry_date',
        'dosage',
        'administration_method',
        'number_of_birds',
        'administered_by',
        'veterinarian_name',
        'cost_per_dose',
        'total_cost',
        'status',
        'completion_date',
        'notes',
        'created_by',
        'scheduled_by',
        'completed_by',
        'actual_vaccination_date',
    ];

    protected $casts = [
        'vaccination_date' => 'date',
        'vaccine_expiry_date' => 'date',
        'completion_date' => 'date',
        'actual_vaccination_date' => 'date',
        'cost_per_dose' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    // Relationships
    public function batch()
    {
        return $this->belongsTo(PoultryBatch::class);
    }

    public function administrator()
    {
        return $this->belongsTo(User::class, 'administered_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeMissed($query)
    {
        return $query->where('status', 'missed');
    }

    public function scopeDueToday($query)
    {
        return $query->where('vaccination_date', today())
                     ->where('status', 'scheduled');
    }

    public function scopeUpcoming($query, $days = 7)
    {
        return $query->whereBetween('vaccination_date', [now(), now()->addDays($days)])
                     ->where('status', 'scheduled');
    }

    public function scopeOverdue($query)
    {
        return $query->where('vaccination_date', '<', today())
                     ->where('status', 'scheduled');
    }

    // Accessors
    public function getVaccinationRateAttribute()
    {
        $totalBirds = $this->batch->current_quantity ?? 0;
        return $totalBirds > 0 && $this->number_of_birds
            ? round(($this->number_of_birds / $totalBirds) * 100, 2)
            : 0;
    }

    public function isDueToday()
    {
        return $this->vaccination_date->isToday() && $this->status === 'scheduled';
    }

    public function isOverdue()
    {
        return $this->vaccination_date->isPast() && $this->status === 'scheduled';
    }

    // Business Logic
    public function markCompleted($birdsVaccinated, $administratorId)
    {
        $this->status = 'completed';
        $this->completion_date = now();
        $this->number_of_birds = $birdsVaccinated;
        $this->administered_by = $administratorId;
        $this->total_cost = $birdsVaccinated * $this->cost_per_dose;
        $this->save();
    }

    public function markMissed($reason = null)
    {
        $this->status = 'missed';
        if ($reason) {
            $this->notes = ($this->notes ? $this->notes . ' | ' : '') . "Missed: $reason";
        }
        $this->save();
    }

    public function reschedule($newDate, $reason = null)
    {
        $this->status = 'rescheduled';
        $this->vaccination_date = $newDate;
        if ($reason) {
            $this->notes = ($this->notes ? $this->notes . ' | ' : '') . "Rescheduled: $reason";
        }
        $this->save();
    }
}
