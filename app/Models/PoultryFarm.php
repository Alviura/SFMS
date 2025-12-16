<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PoultryFarm extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'location',
        'latitude',
        'longitude',
        'total_capacity',
        'farm_type',
        'manager_id',
        'status',
        'established_date',
        'contact_person',
        'phone',
        'email',
        'description',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'established_date' => 'date',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    // Relationships
    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function houses()
    {
        return $this->hasMany(PoultryHouse::class, 'farm_id');
    }

    public function cycles()
    {
        return $this->hasMany(ProductionCycle::class, 'farm_id');
    }

    public function batches()
    {
        return $this->hasMany(PoultryBatch::class, 'farm_id');
    }

    public function warehouses()
    {
        return $this->hasMany(PoultryWarehouse::class, 'farm_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeBroiler($query)
    {
        return $query->whereIn('farm_type', ['broiler', 'mixed']);
    }

    public function scopeLayer($query)
    {
        return $query->whereIn('farm_type', ['layer', 'mixed']);
    }

    // Accessors
    public function getAvailableCapacityAttribute()
    {
        $usedCapacity = $this->houses()->sum('current_occupancy');
        return $this->total_capacity - $usedCapacity;
    }

    public function getUtilizationRateAttribute()
    {
        if ($this->total_capacity == 0) {
            return 0;
        }
        $usedCapacity = $this->houses()->sum('current_occupancy');
        return round(($usedCapacity / $this->total_capacity) * 100, 2);
    }
}
