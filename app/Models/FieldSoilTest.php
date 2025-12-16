<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldSoilTest extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'field_id',
        'user_id',
        'test_date',
        'test_id',
        'laboratory',
        'sample_id',
        'ph_level',
        'organic_matter',
        'nitrogen',
        'phosphorus',
        'potassium',
        'calcium',
        'magnesium',
        'sulfur',
        'zinc',
        'manganese',
        'iron',
        'copper',
        'boron',
        'cec',
        'base_saturation',
        'soil_texture',
        'sand_percentage',
        'silt_percentage',
        'clay_percentage',
        'bulk_density',
        'electrical_conductivity',
        'recommendations',
        'cost',
        'notes',
        'report_file_path',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'test_date' => 'date',
        'ph_level' => 'decimal:2',
        'organic_matter' => 'decimal:2',
        'nitrogen' => 'decimal:2',
        'phosphorus' => 'decimal:2',
        'potassium' => 'decimal:2',
        'calcium' => 'decimal:2',
        'magnesium' => 'decimal:2',
        'sulfur' => 'decimal:2',
        'zinc' => 'decimal:2',
        'manganese' => 'decimal:2',
        'iron' => 'decimal:2',
        'copper' => 'decimal:2',
        'boron' => 'decimal:2',
        'cec' => 'decimal:2',
        'base_saturation' => 'decimal:2',
        'sand_percentage' => 'decimal:2',
        'silt_percentage' => 'decimal:2',
        'clay_percentage' => 'decimal:2',
        'bulk_density' => 'decimal:2',
        'electrical_conductivity' => 'decimal:2',
        'cost' => 'decimal:2',
    ];

    /**
     * Get the field that the soil test is for.
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    /**
     * Get the user who recorded the soil test.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the NPK ratio.
     *
     * @return string|null
     */
    public function getNpkRatioAttribute(): ?string
    {
        if (!$this->nitrogen || !$this->phosphorus || !$this->potassium) {
            return null;
        }
        
        // Find the smallest value to normalize
        $min = min($this->nitrogen, $this->phosphorus, $this->potassium);
        
        // Calculate the ratio
        $n_ratio = round($this->nitrogen / $min);
        $p_ratio = round($this->phosphorus / $min);
        $k_ratio = round($this->potassium / $min);
        
        return "{$n_ratio}-{$p_ratio}-{$k_ratio}";
    }

    /**
     * Get the soil texture based on sand, silt, and clay percentages.
     *
     * @return string|null
     */
    public function getCalculatedSoilTextureAttribute(): ?string
    {
        if (!$this->sand_percentage || !$this->silt_percentage || !$this->clay_percentage) {
            return null;
        }
        
        $sand = $this->sand_percentage;
        $silt = $this->silt_percentage;
        $clay = $this->clay_percentage;
        
        // Simple soil texture classification
        if ($sand >= 70) {
            return 'Sandy';
        } elseif ($clay >= 40) {
            return 'Clay';
        } elseif ($silt >= 80) {
            return 'Silty';
        } elseif ($sand >= 50 && $clay < 20) {
            return 'Sandy Loam';
        } elseif ($clay >= 20 && $clay < 30 && $sand < 50) {
            return 'Clay Loam';
        } elseif ($silt >= 50 && $clay < 30) {
            return 'Silty Loam';
        } else {
            return 'Loam';
        }
    }

    /**
     * Check if the pH level is acidic.
     *
     * @return bool|null
     */
    public function getIsAcidicAttribute(): ?bool
    {
        if ($this->ph_level === null) {
            return null;
        }
        
        return $this->ph_level < 6.5;
    }

    /**
     * Check if the pH level is neutral.
     *
     * @return bool|null
     */
    public function getIsNeutralAttribute(): ?bool
    {
        if ($this->ph_level === null) {
            return null;
        }
        
        return $this->ph_level >= 6.5 && $this->ph_level <= 7.5;
    }

    /**
     * Check if the pH level is alkaline.
     *
     * @return bool|null
     */
    public function getIsAlkalineAttribute(): ?bool
    {
        if ($this->ph_level === null) {
            return null;
        }
        
        return $this->ph_level > 7.5;
    }

    /**
     * Get the pH level category.
     *
     * @return string|null
     */
    public function getPhCategoryAttribute(): ?string
    {
        if ($this->ph_level === null) {
            return null;
        }
        
        if ($this->ph_level < 5.5) {
            return 'Strongly Acidic';
        } elseif ($this->ph_level < 6.5) {
            return 'Moderately Acidic';
        } elseif ($this->ph_level < 7.5) {
            return 'Neutral';
        } elseif ($this->ph_level < 8.5) {
            return 'Moderately Alkaline';
        } else {
            return 'Strongly Alkaline';
        }
    }

    /**
     * Get the organic matter category.
     *
     * @return string|null
     */
    public function getOrganicMatterCategoryAttribute(): ?string
    {
        if ($this->organic_matter === null) {
            return null;
        }
        
        if ($this->organic_matter < 1.0) {
            return 'Very Low';
        } elseif ($this->organic_matter < 2.0) {
            return 'Low';
        } elseif ($this->organic_matter < 4.0) {
            return 'Medium';
        } elseif ($this->organic_matter < 8.0) {
            return 'High';
        } else {
            return 'Very High';
        }
    }

    /**
     * Get the nitrogen category.
     *
     * @return string|null
     */
    public function getNitrogenCategoryAttribute(): ?string
    {
        if ($this->nitrogen === null) {
            return null;
        }
        
        // Assuming nitrogen is in ppm
        if ($this->nitrogen < 10) {
            return 'Very Low';
        } elseif ($this->nitrogen < 20) {
            return 'Low';
        } elseif ($this->nitrogen < 40) {
            return 'Medium';
        } elseif ($this->nitrogen < 80) {
            return 'High';
        } else {
            return 'Very High';
        }
    }

    /**
     * Get the phosphorus category.
     *
     * @return string|null
     */
    public function getPhosphorusCategoryAttribute(): ?string
    {
        if ($this->phosphorus === null) {
            return null;
        }
        
        // Assuming phosphorus is in ppm
        if ($this->phosphorus < 5) {
            return 'Very Low';
        } elseif ($this->phosphorus < 10) {
            return 'Low';
        } elseif ($this->phosphorus < 20) {
            return 'Medium';
        } elseif ($this->phosphorus < 40) {
            return 'High';
        } else {
            return 'Very High';
        }
    }

    /**
     * Get the potassium category.
     *
     * @return string|null
     */
    public function getPotassiumCategoryAttribute(): ?string
    {
        if ($this->potassium === null) {
            return null;
        }
        
        // Assuming potassium is in ppm
        if ($this->potassium < 50) {
            return 'Very Low';
        } elseif ($this->potassium < 100) {
            return 'Low';
        } elseif ($this->potassium < 200) {
            return 'Medium';
        } elseif ($this->potassium < 400) {
            return 'High';
        } else {
            return 'Very High';
        }
    }

    /**
     * Get the CEC category.
     *
     * @return string|null
     */
    public function getCecCategoryAttribute(): ?string
    {
        if ($this->cec === null) {
            return null;
        }
        
        if ($this->cec < 5) {
            return 'Very Low';
        } elseif ($this->cec < 10) {
            return 'Low';
        } elseif ($this->cec < 20) {
            return 'Medium';
        } elseif ($this->cec < 30) {
            return 'High';
        } else {
            return 'Very High';
        }
    }

    /**
     * Get the base saturation category.
     *
     * @return string|null
     */
    public function getBaseSaturationCategoryAttribute(): ?string
    {
        if ($this->base_saturation === null) {
            return null;
        }
        
        if ($this->base_saturation < 40) {
            return 'Very Low';
        } elseif ($this->base_saturation < 60) {
            return 'Low';
        } elseif ($this->base_saturation < 80) {
            return 'Medium';
        } elseif ($this->base_saturation < 90) {
            return 'High';
        } else {
            return 'Very High';
        }
    }

    /**
     * Scope a query to only include soil tests for a specific field.
     */
    public function scopeForField($query, $fieldId)
    {
        return $query->where('field_id', $fieldId);
    }

    /**
     * Scope a query to only include soil tests recorded by a specific user.
     */
    public function scopeRecordedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include soil tests from a specific date.
     */
    public function scopeOnDate($query, $date)
    {
        return $query->where('test_date', $date);
    }

    /**
     * Scope a query to only include soil tests from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('test_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include soil tests from a specific laboratory.
     */
    public function scopeFromLaboratory($query, $laboratory)
    {
        return $query->where('laboratory', 'like', "%{$laboratory}%");
    }

    /**
     * Scope a query to only include soil tests with a specific sample ID.
     */
    public function scopeWithSampleId($query, $sampleId)
    {
        return $query->where('sample_id', $sampleId);
    }

    /**
     * Scope a query to only include soil tests with a pH level in a specific range.
     */
    public function scopeWithPhRange($query, $min, $max)
    {
        return $query->whereBetween('ph_level', [$min, $max]);
    }

    /**
     * Scope a query to only include soil tests with acidic pH.
     */
    public function scopeAcidic($query)
    {
        return $query->where('ph_level', '<', 6.5);
    }

    /**
     * Scope a query to only include soil tests with neutral pH.
     */
    public function scopeNeutral($query)
    {
        return $query->whereBetween('ph_level', [6.5, 7.5]);
    }

    /**
     * Scope a query to only include soil tests with alkaline pH.
     */
    public function scopeAlkaline($query)
    {
        return $query->where('ph_level', '>', 7.5);
    }

    /**
     * Scope a query to only include soil tests with a specific soil texture.
     */
    public function scopeWithSoilTexture($query, $texture)
    {
        return $query->where('soil_texture', 'like', "%{$texture}%");
    }

    /**
     * Scope a query to only include soil tests with organic matter in a specific range.
     */
    public function scopeWithOrganicMatterRange($query, $min, $max)
    {
        return $query->whereBetween('organic_matter', [$min, $max]);
    }

    /**
     * Scope a query to only include soil tests with nitrogen in a specific range.
     */
    public function scopeWithNitrogenRange($query, $min, $max)
    {
        return $query->whereBetween('nitrogen', [$min, $max]);
    }

    /**
     * Scope a query to only include soil tests with phosphorus in a specific range.
     */
    public function scopeWithPhosphorusRange($query, $min, $max)
    {
        return $query->whereBetween('phosphorus', [$min, $max]);
    }

    /**
     * Scope a query to only include soil tests with potassium in a specific range.
     */
    public function scopeWithPotassiumRange($query, $min, $max)
    {
        return $query->whereBetween('potassium', [$min, $max]);
    }

    /**
     * Scope a query to only include soil tests with CEC in a specific range.
     */
    public function scopeWithCecRange($query, $min, $max)
    {
        return $query->whereBetween('cec', [$min, $max]);
    }

    /**
     * Scope a query to only include soil tests with base saturation in a specific range.
     */
    public function scopeWithBaseSaturationRange($query, $min, $max)
    {
        return $query->whereBetween('base_saturation', [$min, $max]);
    }
}
