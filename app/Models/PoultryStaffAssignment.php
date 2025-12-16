<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoultryStaffAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'farm_id',
        'house_id',
        'batch_id',
        'role',
        'start_date',
        'end_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the employee assigned
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the farm
     */
    public function farm()
    {
        return $this->belongsTo(PoultryFarm::class, 'farm_id');
    }

    /**
     * Get the house
     */
    public function house()
    {
        return $this->belongsTo(PoultryHouse::class, 'house_id');
    }

    /**
     * Get the batch
     */
    public function batch()
    {
        return $this->belongsTo(PoultryBatch::class, 'batch_id');
    }

    /**
     * Scope for active assignments
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for completed assignments
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for assignments by farm
     */
    public function scopeForFarm($query, $farmId)
    {
        return $query->where('farm_id', $farmId);
    }

    /**
     * Scope for assignments by employee
     */
    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Complete this assignment
     */
    public function complete()
    {
        $this->update([
            'status' => 'completed',
            'end_date' => now(),
        ]);
    }

    /**
     * Check if assignment is active
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Get duration in days
     */
    public function getDurationAttribute()
    {
        $endDate = $this->end_date ?? now();
        return $this->start_date->diffInDays($endDate);
    }
}
