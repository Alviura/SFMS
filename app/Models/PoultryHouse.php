<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PoultryHouse extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'farm_id',
        'name',
        'house_number',
        'capacity',
        'current_occupancy',
        'house_type',
        'length',
        'width',
        'height',
        'area',
        'number_of_sections',
        'ventilation_type',
        'feeding_system',
        'watering_system',
        'status',
        'last_cleaning_date',
        'last_disinfection_date',
        'equipment_details',
        'notes',
    ];

    protected $casts = [
        'last_cleaning_date' => 'date',
        'last_disinfection_date' => 'date',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'area' => 'decimal:2',
    ];

    // Relationships
    public function farm()
    {
        return $this->belongsTo(PoultryFarm::class);
    }

    public function batches()
    {
        return $this->hasMany(PoultryBatch::class, 'house_id');
    }

    public function activeBatch()
    {
        return $this->hasOne(PoultryBatch::class, 'house_id')->where('status', 'active');
    }

    public function currentBatch()
    {
        return $this->activeBatch();
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeOccupied($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeBroiler($query)
    {
        return $query->whereIn('house_type', ['broiler', 'brooding']);
    }

    public function scopeLayer($query)
    {
        return $query->whereIn('house_type', ['layer', 'growing']);
    }

    // Accessors
    public function getAvailableCapacityAttribute()
    {
        return $this->capacity - $this->current_occupancy;
    }

    public function getOccupancyRateAttribute()
    {
        return $this->capacity > 0 ? round(($this->current_occupancy / $this->capacity) * 100, 2) : 0;
    }

    public function getDaysSinceCleaningAttribute()
    {
        return $this->last_cleaning_date ? $this->last_cleaning_date->diffInDays(now()) : null;
    }

    public function getDaysSinceDisinfectionAttribute()
    {
        return $this->last_disinfection_date ? $this->last_disinfection_date->diffInDays(now()) : null;
    }

    // Business Logic
    public function isReadyForNewBatch()
    {
        return $this->status === 'active' &&
               $this->current_occupancy === 0 &&
               $this->last_cleaning_date &&
               $this->last_disinfection_date &&
               $this->last_cleaning_date->diffInDays(now()) <= 7;
    }

    public function updateOccupancy($quantity)
    {
        $this->current_occupancy = $quantity;
        $this->status = $quantity > 0 ? 'inactive' : 'active';
        $this->save();
    }

    public function isOverCapacity()
    {
        return $this->current_occupancy > $this->capacity;
    }
}
