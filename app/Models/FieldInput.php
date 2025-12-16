<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldInput extends Model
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
        'input_type',
        'input_name',
        'description',
        'manufacturer',
        'batch_number',
        'application_date',
        'quantity',
        'unit',
        'cost_per_unit',
        'total_cost',
        'area_covered',
        'area_unit',
        'application_rate',
        'application_method',
        'notes',
        'image_path',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'application_date' => 'date',
        'quantity' => 'decimal:2',
        'cost_per_unit' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'area_covered' => 'decimal:2',
        'application_rate' => 'decimal:2',
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($input) {
            // Calculate total cost if not provided
            if ($input->total_cost === null && $input->cost_per_unit !== null) {
                $input->total_cost = $input->quantity * $input->cost_per_unit;
            }
            
            // Calculate application rate if not provided
            if ($input->application_rate === null && $input->area_covered > 0) {
                $input->application_rate = $input->quantity / $input->area_covered;
            }
        });

        static::updating(function ($input) {
            // Calculate total cost if not provided
            if ($input->total_cost === null && $input->cost_per_unit !== null) {
                $input->total_cost = $input->quantity * $input->cost_per_unit;
            }
            
            // Calculate application rate if not provided
            if ($input->application_rate === null && $input->area_covered > 0) {
                $input->application_rate = $input->quantity / $input->area_covered;
            }
        });
    }

    /**
     * Get the field that the input is for.
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    /**
     * Get the crop planting that the input is for.
     */
    public function cropPlanting(): BelongsTo
    {
        return $this->belongsTo(CropPlanting::class);
    }

    /**
     * Get the employee who applied the input.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who recorded the input.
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
     * Get the application rate in the specified unit.
     *
     * @param string $unit
     * @return float|null
     */
    public function getApplicationRateInUnit(string $unit = null): ?float
    {
        if ($this->application_rate === null) {
            return null;
        }
        
        $unit = $unit ?: $this->area_unit;
        
        if ($unit === $this->area_unit) {
            return (float) $this->application_rate;
        }
        
        // Convert between acres and hectares
        if ($this->area_unit === 'acre' && $unit === 'hectare') {
            return (float) $this->application_rate * 2.47105;
        } elseif ($this->area_unit === 'hectare' && $unit === 'acre') {
            return (float) $this->application_rate * 0.404686;
        }
        
        return (float) $this->application_rate;
    }

    /**
     * Get the application rate in acres.
     *
     * @return float|null
     */
    public function getApplicationRateInAcresAttribute(): ?float
    {
        return $this->getApplicationRateInUnit('acre');
    }

    /**
     * Get the application rate in hectares.
     *
     * @return float|null
     */
    public function getApplicationRateInHectaresAttribute(): ?float
    {
        return $this->getApplicationRateInUnit('hectare');
    }

    /**
     * Get the cost per acre/hectare.
     *
     * @return float|null
     */
    public function getCostPerUnitAreaAttribute(): ?float
    {
        if (!$this->area_covered || $this->area_covered <= 0) {
            return null;
        }
        
        return $this->total_cost / $this->area_covered;
    }

    /**
     * Check if the input is a fertilizer.
     *
     * @return bool
     */
    public function getIsFertilizerAttribute(): bool
    {
        return $this->input_type === 'fertilizer';
    }

    /**
     * Check if the input is a pesticide.
     *
     * @return bool
     */
    public function getIsPesticideAttribute(): bool
    {
        return $this->input_type === 'pesticide';
    }

    /**
     * Check if the input is a herbicide.
     *
     * @return bool
     */
    public function getIsHerbicideAttribute(): bool
    {
        return $this->input_type === 'herbicide';
    }

    /**
     * Check if the input is a fungicide.
     *
     * @return bool
     */
    public function getIsFungicideAttribute(): bool
    {
        return $this->input_type === 'fungicide';
    }

    /**
     * Check if the input is a seed.
     *
     * @return bool
     */
    public function getIsSeedAttribute(): bool
    {
        return $this->input_type === 'seed';
    }

    /**
     * Check if the input is water.
     *
     * @return bool
     */
    public function getIsWaterAttribute(): bool
    {
        return $this->input_type === 'water';
    }

    /**
     * Check if the input is manure.
     *
     * @return bool
     */
    public function getIsManureAttribute(): bool
    {
        return $this->input_type === 'manure';
    }

    /**
     * Check if the input is lime.
     *
     * @return bool
     */
    public function getIsLimeAttribute(): bool
    {
        return $this->input_type === 'lime';
    }

    /**
     * Check if the input is other.
     *
     * @return bool
     */
    public function getIsOtherAttribute(): bool
    {
        return $this->input_type === 'other';
    }

    /**
     * Scope a query to only include inputs with a specific input type.
     */
    public function scopeWithInputType($query, $type)
    {
        return $query->where('input_type', $type);
    }

    /**
     * Scope a query to only include fertilizer inputs.
     */
    public function scopeFertilizer($query)
    {
        return $query->where('input_type', 'fertilizer');
    }

    /**
     * Scope a query to only include pesticide inputs.
     */
    public function scopePesticide($query)
    {
        return $query->where('input_type', 'pesticide');
    }

    /**
     * Scope a query to only include herbicide inputs.
     */
    public function scopeHerbicide($query)
    {
        return $query->where('input_type', 'herbicide');
    }

    /**
     * Scope a query to only include fungicide inputs.
     */
    public function scopeFungicide($query)
    {
        return $query->where('input_type', 'fungicide');
    }

    /**
     * Scope a query to only include seed inputs.
     */
    public function scopeSeed($query)
    {
        return $query->where('input_type', 'seed');
    }

    /**
     * Scope a query to only include water inputs.
     */
    public function scopeWater($query)
    {
        return $query->where('input_type', 'water');
    }

    /**
     * Scope a query to only include manure inputs.
     */
    public function scopeManure($query)
    {
        return $query->where('input_type', 'manure');
    }

    /**
     * Scope a query to only include lime inputs.
     */
    public function scopeLime($query)
    {
        return $query->where('input_type', 'lime');
    }

    /**
     * Scope a query to only include other inputs.
     */
    public function scopeOther($query)
    {
        return $query->where('input_type', 'other');
    }

    /**
     * Scope a query to only include inputs for a specific field.
     */
    public function scopeForField($query, $fieldId)
    {
        return $query->where('field_id', $fieldId);
    }

    /**
     * Scope a query to only include inputs for a specific crop planting.
     */
    public function scopeForCropPlanting($query, $cropPlantingId)
    {
        return $query->where('crop_planting_id', $cropPlantingId);
    }

    /**
     * Scope a query to only include inputs applied by a specific employee.
     */
    public function scopeAppliedBy($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Scope a query to only include inputs recorded by a specific user.
     */
    public function scopeRecordedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include inputs from a specific date.
     */
    public function scopeOnDate($query, $date)
    {
        return $query->where('application_date', $date);
    }

    /**
     * Scope a query to only include inputs from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('application_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include inputs with a specific manufacturer.
     */
    public function scopeFromManufacturer($query, $manufacturer)
    {
        return $query->where('manufacturer', $manufacturer);
    }

    /**
     * Scope a query to only include inputs with a specific batch number.
     */
    public function scopeWithBatchNumber($query, $batchNumber)
    {
        return $query->where('batch_number', $batchNumber);
    }

    /**
     * Scope a query to only include inputs with a specific application method.
     */
    public function scopeWithApplicationMethod($query, $method)
    {
        return $query->where('application_method', 'like', "%{$method}%");
    }
}
