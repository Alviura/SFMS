<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldActivity extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'field_id',
        'crop_planting_id',
        'employee_id',
        'user_id',
        'activity_type',
        'activity_name',
        'description',
        'activity_date',
        'start_time',
        'end_time',
        'area_covered',
        'area_unit',
        'labor_hours',
        'labor_cost',
        'equipment_cost',
        'material_cost',
        'total_cost',
        'status',
        'notes',
        'image_path',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'activity_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'area_covered' => 'decimal:2',
        'labor_hours' => 'decimal:2',
        'labor_cost' => 'decimal:2',
        'equipment_cost' => 'decimal:2',
        'material_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($activity) {
            // Calculate total cost if not provided
            if ($activity->total_cost === null) {
                $activity->total_cost = 
                    ($activity->labor_cost ?: 0) + 
                    ($activity->equipment_cost ?: 0) + 
                    ($activity->material_cost ?: 0);
            }
        });

        static::updating(function ($activity) {
            // Calculate total cost if not provided
            if ($activity->total_cost === null) {
                $activity->total_cost = 
                    ($activity->labor_cost ?: 0) + 
                    ($activity->equipment_cost ?: 0) + 
                    ($activity->material_cost ?: 0);
            }
        });
    }

    /**
     * Get the field that the activity is for.
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    /**
     * Get the crop planting that the activity is for.
     */
    public function cropPlanting(): BelongsTo
    {
        return $this->belongsTo(CropPlanting::class);
    }

    /**
     * Get the employee who performed the activity.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who recorded the activity.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the area covered in the specified unit.
     *
     * @param string $unit
     * @return float|null
     */
    public function getAreaCoveredInUnit(string $unit = null): ?float
    {
        if ($this->area_covered === null) {
            return null;
        }
        
        $unit = $unit ?: $this->area_unit;
        
        if ($unit === $this->area_unit) {
            return (float) $this->area_covered;
        }
        
        // Convert between acres and hectares
        if ($this->area_unit === 'acre' && $unit === 'hectare') {
            return (float) $this->area_covered * 0.404686;
        } elseif ($this->area_unit === 'hectare' && $unit === 'acre') {
            return (float) $this->area_covered * 2.47105;
        }
        
        return (float) $this->area_covered;
    }

    /**
     * Get the area covered in acres.
     *
     * @return float|null
     */
    public function getAreaCoveredInAcresAttribute(): ?float
    {
        return $this->getAreaCoveredInUnit('acre');
    }

    /**
     * Get the area covered in hectares.
     *
     * @return float|null
     */
    public function getAreaCoveredInHectaresAttribute(): ?float
    {
        return $this->getAreaCoveredInUnit('hectare');
    }

    /**
     * Get the duration in minutes.
     *
     * @return int|null
     */
    public function getDurationMinutesAttribute(): ?int
    {
        if (!$this->start_time || !$this->end_time) {
            return null;
        }
        
        return $this->start_time->diffInMinutes($this->end_time);
    }

    /**
     * Get the duration in hours.
     *
     * @return float|null
     */
    public function getDurationHoursAttribute(): ?float
    {
        if (!$this->duration_minutes) {
            return null;
        }
        
        return $this->duration_minutes / 60;
    }

    /**
     * Get the cost per acre/hectare.
     *
     * @return float|null
     */
    public function getCostPerUnitAttribute(): ?float
    {
        if (!$this->area_covered || $this->area_covered <= 0) {
            return null;
        }
        
        return $this->total_cost / $this->area_covered;
    }

    /**
     * Get the cost per hour.
     *
     * @return float|null
     */
    public function getCostPerHourAttribute(): ?float
    {
        if (!$this->duration_hours || $this->duration_hours <= 0) {
            return null;
        }
        
        return $this->total_cost / $this->duration_hours;
    }

    /**
     * Check if the activity is planned.
     *
     * @return bool
     */
    public function getIsPlannedAttribute(): bool
    {
        return $this->status === 'planned';
    }

    /**
     * Check if the activity is in progress.
     *
     * @return bool
     */
    public function getIsInProgressAttribute(): bool
    {
        return $this->status === 'in_progress';
    }

    /**
     * Check if the activity is completed.
     *
     * @return bool
     */
    public function getIsCompletedAttribute(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if the activity is cancelled.
     *
     * @return bool
     */
    public function getIsCancelledAttribute(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Scope a query to only include activities with a specific activity type.
     */
    public function scopeWithActivityType($query, $type)
    {
        return $query->where('activity_type', $type);
    }

    /**
     * Scope a query to only include activities with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include planned activities.
     */
    public function scopePlanned($query)
    {
        return $query->where('status', 'planned');
    }

    /**
     * Scope a query to only include in-progress activities.
     */
    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    /**
     * Scope a query to only include completed activities.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope a query to only include cancelled activities.
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Scope a query to only include activities for a specific field.
     */
    public function scopeForField($query, $fieldId)
    {
        return $query->where('field_id', $fieldId);
    }

    /**
     * Scope a query to only include activities for a specific crop planting.
     */
    public function scopeForCropPlanting($query, $cropPlantingId)
    {
        return $query->where('crop_planting_id', $cropPlantingId);
    }

    /**
     * Scope a query to only include activities performed by a specific employee.
     */
    public function scopePerformedBy($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Scope a query to only include activities recorded by a specific user.
     */
    public function scopeRecordedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include activities from a specific date.
     */
    public function scopeOnDate($query, $date)
    {
        return $query->where('activity_date', $date);
    }

    /**
     * Scope a query to only include activities from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('activity_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include land preparation activities.
     */
    public function scopeLandPreparation($query)
    {
        return $query->where('activity_type', 'land_preparation');
    }

    /**
     * Scope a query to only include planting activities.
     */
    public function scopePlanting($query)
    {
        return $query->where('activity_type', 'planting');
    }

    /**
     * Scope a query to only include fertilizer application activities.
     */
    public function scopeFertilizerApplication($query)
    {
        return $query->where('activity_type', 'fertilizer_application');
    }

    /**
     * Scope a query to only include pesticide application activities.
     */
    public function scopePesticideApplication($query)
    {
        return $query->where('activity_type', 'pesticide_application');
    }

    /**
     * Scope a query to only include weeding activities.
     */
    public function scopeWeeding($query)
    {
        return $query->where('activity_type', 'weeding');
    }

    /**
     * Scope a query to only include irrigation activities.
     */
    public function scopeIrrigation($query)
    {
        return $query->where('activity_type', 'irrigation');
    }

    /**
     * Scope a query to only include pruning activities.
     */
    public function scopePruning($query)
    {
        return $query->where('activity_type', 'pruning');
    }

    /**
     * Scope a query to only include harvesting activities.
     */
    public function scopeHarvesting($query)
    {
        return $query->where('activity_type', 'harvesting');
    }

    /**
     * Scope a query to only include monitoring activities.
     */
    public function scopeMonitoring($query)
    {
        return $query->where('activity_type', 'monitoring');
    }

    /**
     * Scope a query to only include other activities.
     */
    public function scopeOther($query)
    {
        return $query->where('activity_type', 'other');
    }
}
