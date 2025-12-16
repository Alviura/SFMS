<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldWeatherRecord extends Model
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
        'record_date',
        'record_time',
        'source',
        'source_details',
        'temperature',
        'humidity',
        'precipitation',
        'wind_speed',
        'wind_direction',
        'pressure',
        'solar_radiation',
        'soil_temperature',
        'soil_moisture',
        'leaf_wetness',
        'dew_point',
        'evapotranspiration',
        'weather_condition',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'record_date' => 'date',
        'record_time' => 'datetime:H:i',
        'temperature' => 'decimal:2',
        'humidity' => 'decimal:2',
        'precipitation' => 'decimal:2',
        'wind_speed' => 'decimal:2',
        'pressure' => 'decimal:2',
        'solar_radiation' => 'decimal:2',
        'soil_temperature' => 'decimal:2',
        'soil_moisture' => 'decimal:2',
        'leaf_wetness' => 'decimal:2',
        'dew_point' => 'decimal:2',
        'evapotranspiration' => 'decimal:2',
    ];

    /**
     * Get the field that the weather record is for.
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    /**
     * Get the user who recorded the weather data.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the temperature in Fahrenheit.
     *
     * @return float|null
     */
    public function getTemperatureFahrenheitAttribute(): ?float
    {
        if ($this->temperature === null) {
            return null;
        }
        
        return ($this->temperature * 9/5) + 32;
    }

    /**
     * Get the soil temperature in Fahrenheit.
     *
     * @return float|null
     */
    public function getSoilTemperatureFahrenheitAttribute(): ?float
    {
        if ($this->soil_temperature === null) {
            return null;
        }
        
        return ($this->soil_temperature * 9/5) + 32;
    }

    /**
     * Get the dew point in Fahrenheit.
     *
     * @return float|null
     */
    public function getDewPointFahrenheitAttribute(): ?float
    {
        if ($this->dew_point === null) {
            return null;
        }
        
        return ($this->dew_point * 9/5) + 32;
    }

    /**
     * Get the wind speed in miles per hour.
     *
     * @return float|null
     */
    public function getWindSpeedMphAttribute(): ?float
    {
        if ($this->wind_speed === null) {
            return null;
        }
        
        return $this->wind_speed * 0.621371;
    }

    /**
     * Get the precipitation in inches.
     *
     * @return float|null
     */
    public function getPrecipitationInchesAttribute(): ?float
    {
        if ($this->precipitation === null) {
            return null;
        }
        
        return $this->precipitation * 0.0393701;
    }

    /**
     * Get the evapotranspiration in inches.
     *
     * @return float|null
     */
    public function getEvapotranspirationInchesAttribute(): ?float
    {
        if ($this->evapotranspiration === null) {
            return null;
        }
        
        return $this->evapotranspiration * 0.0393701;
    }

    /**
     * Get the pressure in inches of mercury.
     *
     * @return float|null
     */
    public function getPressureInHgAttribute(): ?float
    {
        if ($this->pressure === null) {
            return null;
        }
        
        return $this->pressure * 0.02953;
    }

    /**
     * Get the heat index.
     *
     * @return float|null
     */
    public function getHeatIndexAttribute(): ?float
    {
        if ($this->temperature === null || $this->humidity === null) {
            return null;
        }
        
        $t = $this->temperature;
        $rh = $this->humidity;
        
        // Heat index calculation is only valid for temperatures above 26.7°C (80°F)
        if ($t < 26.7) {
            return $t;
        }
        
        // Heat index formula (simplified version)
        $hi = -8.784695 + 1.61139411 * $t + 2.338549 * $rh - 0.14611605 * $t * $rh - 0.012308094 * $t * $t - 0.016424828 * $rh * $rh + 0.002211732 * $t * $t * $rh + 0.00072546 * $t * $rh * $rh - 0.000003582 * $t * $t * $rh * $rh;
        
        return $hi;
    }

    /**
     * Get the wind chill.
     *
     * @return float|null
     */
    public function getWindChillAttribute(): ?float
    {
        if ($this->temperature === null || $this->wind_speed === null) {
            return null;
        }
        
        $t = $this->temperature;
        $v = $this->wind_speed;
        
        // Wind chill calculation is only valid for temperatures below 10°C (50°F) and wind speeds above 4.8 km/h (3 mph)
        if ($t >= 10 || $v <= 4.8) {
            return $t;
        }
        
        // Wind chill formula
        $wc = 13.12 + 0.6215 * $t - 11.37 * pow($v, 0.16) + 0.3965 * $t * pow($v, 0.16);
        
        return $wc;
    }

    /**
     * Get the temperature category.
     *
     * @return string|null
     */
    public function getTemperatureCategoryAttribute(): ?string
    {
        if ($this->temperature === null) {
            return null;
        }
        
        if ($this->temperature < 0) {
            return 'Freezing';
        } elseif ($this->temperature < 10) {
            return 'Cold';
        } elseif ($this->temperature < 20) {
            return 'Cool';
        } elseif ($this->temperature < 30) {
            return 'Warm';
        } elseif ($this->temperature < 35) {
            return 'Hot';
        } else {
            return 'Very Hot';
        }
    }

    /**
     * Get the humidity category.
     *
     * @return string|null
     */
    public function getHumidityCategoryAttribute(): ?string
    {
        if ($this->humidity === null) {
            return null;
        }
        
        if ($this->humidity < 30) {
            return 'Very Dry';
        } elseif ($this->humidity < 50) {
            return 'Dry';
        } elseif ($this->humidity < 70) {
            return 'Moderate';
        } elseif ($this->humidity < 90) {
            return 'Humid';
        } else {
            return 'Very Humid';
        }
    }

    /**
     * Get the precipitation category.
     *
     * @return string|null
     */
    public function getPrecipitationCategoryAttribute(): ?string
    {
        if ($this->precipitation === null) {
            return null;
        }
        
        if ($this->precipitation == 0) {
            return 'None';
        } elseif ($this->precipitation < 2.5) {
            return 'Light';
        } elseif ($this->precipitation < 10) {
            return 'Moderate';
        } elseif ($this->precipitation < 50) {
            return 'Heavy';
        } else {
            return 'Very Heavy';
        }
    }

    /**
     * Get the wind speed category.
     *
     * @return string|null
     */
    public function getWindSpeedCategoryAttribute(): ?string
    {
        if ($this->wind_speed === null) {
            return null;
        }
        
        if ($this->wind_speed < 1) {
            return 'Calm';
        } elseif ($this->wind_speed < 5) {
            return 'Light Air';
        } elseif ($this->wind_speed < 11) {
            return 'Light Breeze';
        } elseif ($this->wind_speed < 19) {
            return 'Gentle Breeze';
        } elseif ($this->wind_speed < 28) {
            return 'Moderate Breeze';
        } elseif ($this->wind_speed < 38) {
            return 'Fresh Breeze';
        } elseif ($this->wind_speed < 49) {
            return 'Strong Breeze';
        } elseif ($this->wind_speed < 61) {
            return 'Near Gale';
        } elseif ($this->wind_speed < 74) {
            return 'Gale';
        } elseif ($this->wind_speed < 88) {
            return 'Strong Gale';
        } elseif ($this->wind_speed < 102) {
            return 'Storm';
        } elseif ($this->wind_speed < 117) {
            return 'Violent Storm';
        } else {
            return 'Hurricane';
        }
    }

    /**
     * Get the soil moisture category.
     *
     * @return string|null
     */
    public function getSoilMoistureCategoryAttribute(): ?string
    {
        if ($this->soil_moisture === null) {
            return null;
        }
        
        if ($this->soil_moisture < 10) {
            return 'Very Dry';
        } elseif ($this->soil_moisture < 20) {
            return 'Dry';
        } elseif ($this->soil_moisture < 40) {
            return 'Moderate';
        } elseif ($this->soil_moisture < 60) {
            return 'Moist';
        } elseif ($this->soil_moisture < 80) {
            return 'Wet';
        } else {
            return 'Very Wet';
        }
    }

    /**
     * Check if the weather record is from a manual source.
     *
     * @return bool
     */
    public function getIsManualAttribute(): bool
    {
        return $this->source === 'manual';
    }

    /**
     * Check if the weather record is from a weather station.
     *
     * @return bool
     */
    public function getIsWeatherStationAttribute(): bool
    {
        return $this->source === 'weather_station';
    }

    /**
     * Check if the weather record is from an API.
     *
     * @return bool
     */
    public function getIsApiAttribute(): bool
    {
        return $this->source === 'api';
    }

    /**
     * Check if the weather record is from another source.
     *
     * @return bool
     */
    public function getIsOtherSourceAttribute(): bool
    {
        return $this->source === 'other';
    }

    /**
     * Scope a query to only include weather records for a specific field.
     */
    public function scopeForField($query, $fieldId)
    {
        return $query->where('field_id', $fieldId);
    }

    /**
     * Scope a query to only include weather records recorded by a specific user.
     */
    public function scopeRecordedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include weather records from a specific date.
     */
    public function scopeOnDate($query, $date)
    {
        return $query->where('record_date', $date);
    }

    /**
     * Scope a query to only include weather records from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('record_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include weather records from a specific source.
     */
    public function scopeFromSource($query, $source)
    {
        return $query->where('source', $source);
    }

    /**
     * Scope a query to only include manual weather records.
     */
    public function scopeManual($query)
    {
        return $query->where('source', 'manual');
    }

    /**
     * Scope a query to only include weather station records.
     */
    public function scopeWeatherStation($query)
    {
        return $query->where('source', 'weather_station');
    }

    /**
     * Scope a query to only include API weather records.
     */
    public function scopeApi($query)
    {
        return $query->where('source', 'api');
    }

    /**
     * Scope a query to only include weather records from other sources.
     */
    public function scopeOtherSource($query)
    {
        return $query->where('source', 'other');
    }

    /**
     * Scope a query to only include weather records with a specific weather condition.
     */
    public function scopeWithWeatherCondition($query, $condition)
    {
        return $query->where('weather_condition', 'like', "%{$condition}%");
    }

    /**
     * Scope a query to only include weather records with a temperature in a specific range.
     */
    public function scopeWithTemperatureRange($query, $min, $max)
    {
        return $query->whereBetween('temperature', [$min, $max]);
    }

    /**
     * Scope a query to only include weather records with a humidity in a specific range.
     */
    public function scopeWithHumidityRange($query, $min, $max)
    {
        return $query->whereBetween('humidity', [$min, $max]);
    }

    /**
     * Scope a query to only include weather records with precipitation in a specific range.
     */
    public function scopeWithPrecipitationRange($query, $min, $max)
    {
        return $query->whereBetween('precipitation', [$min, $max]);
    }

    /**
     * Scope a query to only include weather records with a wind speed in a specific range.
     */
    public function scopeWithWindSpeedRange($query, $min, $max)
    {
        return $query->whereBetween('wind_speed', [$min, $max]);
    }

    /**
     * Scope a query to only include weather records with a specific wind direction.
     */
    public function scopeWithWindDirection($query, $direction)
    {
        return $query->where('wind_direction', $direction);
    }

    /**
     * Scope a query to only include weather records with a soil temperature in a specific range.
     */
    public function scopeWithSoilTemperatureRange($query, $min, $max)
    {
        return $query->whereBetween('soil_temperature', [$min, $max]);
    }

    /**
     * Scope a query to only include weather records with a soil moisture in a specific range.
     */
    public function scopeWithSoilMoistureRange($query, $min, $max)
    {
        return $query->whereBetween('soil_moisture', [$min, $max]);
    }

    /**
     * Scope a query to only include weather records with precipitation.
     */
    public function scopeWithPrecipitation($query)
    {
        return $query->where('precipitation', '>', 0);
    }

    /**
     * Scope a query to only include weather records without precipitation.
     */
    public function scopeWithoutPrecipitation($query)
    {
        return $query->where(function ($query) {
            $query->where('precipitation', 0)
                  ->orWhereNull('precipitation');
        });
    }
}
