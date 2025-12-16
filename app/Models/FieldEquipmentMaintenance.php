<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FieldEquipmentMaintenance extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'equipment_id',
        'employee_id',
        'user_id',
        'maintenance_date',
        'start_time',
        'end_time',
        'hours_spent',
        'maintenance_type',
        'title',
        'description',
        'meter_reading',
        'parts_cost',
        'labor_cost',
        'service_cost',
        'other_costs',
        'total_cost',
        'is_warranty_claim',
        'warranty_claim_number',
        'is_completed',
        'next_maintenance_date',
        'next_maintenance_meter',
        'parts_replaced',
        'parts_repaired',
        'issues_found',
        'recommendations',
        'service_provider',
        'invoice_number',
        'receipt_file_path',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'maintenance_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'hours_spent' => 'decimal:2',
        'meter_reading' => 'decimal:2',
        'parts_cost' => 'decimal:2',
        'labor_cost' => 'decimal:2',
        'service_cost' => 'decimal:2',
        'other_costs' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'is_warranty_claim' => 'boolean',
        'is_completed' => 'boolean',
        'next_maintenance_date' => 'date',
        'next_maintenance_meter' => 'decimal:2',
    ];

    /**
     * Get the equipment that was maintained.
     */
    public function equipment(): BelongsTo
    {
        return $this->belongsTo(FieldEquipment::class, 'equipment_id');
    }

    /**
     * Get the employee who performed the maintenance.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who recorded the maintenance.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the cost breakdown.
     *
     * @return array
     */
    public function getCostBreakdownAttribute(): array
    {
        return [
            'parts' => $this->parts_cost ?? 0,
            'labor' => $this->labor_cost ?? 0,
            'service' => $this->service_cost ?? 0,
            'other' => $this->other_costs ?? 0,
            'total' => $this->total_cost ?? 0,
        ];
    }

    /**
     * Get the parts cost percentage of total cost.
     *
     * @return float|null
     */
    public function getPartsCostPercentageAttribute(): ?float
    {
        if (!$this->total_cost || $this->total_cost == 0 || !$this->parts_cost) {
            return null;
        }
        
        return ($this->parts_cost / $this->total_cost) * 100;
    }

    /**
     * Get the labor cost percentage of total cost.
     *
     * @return float|null
     */
    public function getLaborCostPercentageAttribute(): ?float
    {
        if (!$this->total_cost || $this->total_cost == 0 || !$this->labor_cost) {
            return null;
        }
        
        return ($this->labor_cost / $this->total_cost) * 100;
    }

    /**
     * Get the service cost percentage of total cost.
     *
     * @return float|null
     */
    public function getServiceCostPercentageAttribute(): ?float
    {
        if (!$this->total_cost || $this->total_cost == 0 || !$this->service_cost) {
            return null;
        }
        
        return ($this->service_cost / $this->total_cost) * 100;
    }

    /**
     * Get the other costs percentage of total cost.
     *
     * @return float|null
     */
    public function getOtherCostsPercentageAttribute(): ?float
    {
        if (!$this->total_cost || $this->total_cost == 0 || !$this->other_costs) {
            return null;
        }
        
        return ($this->other_costs / $this->total_cost) * 100;
    }

    /**
     * Get the days until next maintenance.
     *
     * @return int|null
     */
    public function getDaysUntilNextMaintenanceAttribute(): ?int
    {
        if (!$this->next_maintenance_date) {
            return null;
        }
        
        $today = now();
        
        if ($today > $this->next_maintenance_date) {
            return -$today->diffInDays($this->next_maintenance_date);
        }
        
        return $today->diffInDays($this->next_maintenance_date);
    }

    /**
     * Get the maintenance status.
     *
     * @return string
     */
    public function getStatusAttribute(): string
    {
        if (!$this->is_completed) {
            return 'In Progress';
        }
        
        return 'Completed';
    }

    /**
     * Get the maintenance duration in hours.
     *
     * @return float|null
     */
    public function getDurationHoursAttribute(): ?float
    {
        if ($this->hours_spent) {
            return $this->hours_spent;
        }
        
        if (!$this->start_time || !$this->end_time) {
            return null;
        }
        
        $start = \Carbon\Carbon::parse($this->maintenance_date->format('Y-m-d') . ' ' . $this->start_time->format('H:i:s'));
        $end = \Carbon\Carbon::parse($this->maintenance_date->format('Y-m-d') . ' ' . $this->end_time->format('H:i:s'));
        
        // If end time is before start time, assume it's the next day
        if ($end < $start) {
            $end->addDay();
        }
        
        return $end->diffInMinutes($start) / 60;
    }

    /**
     * Check if the maintenance is scheduled.
     *
     * @return bool
     */
    public function getIsScheduledAttribute(): bool
    {
        return $this->maintenance_type === 'scheduled';
    }

    /**
     * Check if the maintenance is preventive.
     *
     * @return bool
     */
    public function getIsPreventiveAttribute(): bool
    {
        return $this->maintenance_type === 'preventive';
    }

    /**
     * Check if the maintenance is corrective.
     *
     * @return bool
     */
    public function getIsCorrectiveAttribute(): bool
    {
        return $this->maintenance_type === 'corrective';
    }

    /**
     * Check if the maintenance is emergency.
     *
     * @return bool
     */
    public function getIsEmergencyAttribute(): bool
    {
        return $this->maintenance_type === 'emergency';
    }

    /**
     * Check if the maintenance is an inspection.
     *
     * @return bool
     */
    public function getIsInspectionAttribute(): bool
    {
        return $this->maintenance_type === 'inspection';
    }

    /**
     * Check if the maintenance is of other type.
     *
     * @return bool
     */
    public function getIsOtherTypeAttribute(): bool
    {
        return $this->maintenance_type === 'other';
    }

    /**
     * Check if the maintenance is overdue.
     *
     * @return bool|null
     */
    public function getIsOverdueAttribute(): ?bool
    {
        if (!$this->next_maintenance_date) {
            return null;
        }
        
        return now() > $this->next_maintenance_date;
    }

    /**
     * Check if the maintenance is due soon (within 7 days).
     *
     * @return bool|null
     */
    public function getIsDueSoonAttribute(): ?bool
    {
        if (!$this->next_maintenance_date || $this->is_overdue) {
            return null;
        }
        
        return now()->diffInDays($this->next_maintenance_date) <= 7;
    }

    /**
     * Get the maintenance cost per hour.
     *
     * @return float|null
     */
    public function getCostPerHourAttribute(): ?float
    {
        if (!$this->total_cost || !$this->duration_hours || $this->duration_hours == 0) {
            return null;
        }
        
        return $this->total_cost / $this->duration_hours;
    }

    /**
     * Scope a query to only include maintenance for a specific equipment.
     */
    public function scopeForEquipment($query, $equipmentId)
    {
        return $query->where('equipment_id', $equipmentId);
    }

    /**
     * Scope a query to only include maintenance performed by a specific employee.
     */
    public function scopeByEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Scope a query to only include maintenance recorded by a specific user.
     */
    public function scopeRecordedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include maintenance on a specific date.
     */
    public function scopeOnDate($query, $date)
    {
        return $query->where('maintenance_date', $date);
    }

    /**
     * Scope a query to only include maintenance within a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('maintenance_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include maintenance of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('maintenance_type', $type);
    }

    /**
     * Scope a query to only include scheduled maintenance.
     */
    public function scopeScheduled($query)
    {
        return $query->where('maintenance_type', 'scheduled');
    }

    /**
     * Scope a query to only include preventive maintenance.
     */
    public function scopePreventive($query)
    {
        return $query->where('maintenance_type', 'preventive');
    }

    /**
     * Scope a query to only include corrective maintenance.
     */
    public function scopeCorrective($query)
    {
        return $query->where('maintenance_type', 'corrective');
    }

    /**
     * Scope a query to only include emergency maintenance.
     */
    public function scopeEmergency($query)
    {
        return $query->where('maintenance_type', 'emergency');
    }

    /**
     * Scope a query to only include inspection maintenance.
     */
    public function scopeInspection($query)
    {
        return $query->where('maintenance_type', 'inspection');
    }

    /**
     * Scope a query to only include other types of maintenance.
     */
    public function scopeOtherType($query)
    {
        return $query->where('maintenance_type', 'other');
    }

    /**
     * Scope a query to only include completed maintenance.
     */
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    /**
     * Scope a query to only include in-progress maintenance.
     */
    public function scopeInProgress($query)
    {
        return $query->where('is_completed', false);
    }

    /**
     * Scope a query to only include warranty claims.
     */
    public function scopeWarrantyClaims($query)
    {
        return $query->where('is_warranty_claim', true);
    }

    /**
     * Scope a query to only include non-warranty maintenance.
     */
    public function scopeNonWarranty($query)
    {
        return $query->where('is_warranty_claim', false);
    }

    /**
     * Scope a query to only include maintenance with a specific service provider.
     */
    public function scopeWithServiceProvider($query, $serviceProvider)
    {
        return $query->where('service_provider', 'like', "%{$serviceProvider}%");
    }

    /**
     * Scope a query to only include maintenance with a specific invoice number.
     */
    public function scopeWithInvoiceNumber($query, $invoiceNumber)
    {
        return $query->where('invoice_number', $invoiceNumber);
    }

    /**
     * Scope a query to only include maintenance with total cost in a specific range.
     */
    public function scopeWithTotalCostRange($query, $min, $max)
    {
        return $query->whereBetween('total_cost', [$min, $max]);
    }

    /**
     * Scope a query to only include maintenance with hours spent in a specific range.
     */
    public function scopeWithHoursSpentRange($query, $min, $max)
    {
        return $query->whereBetween('hours_spent', [$min, $max]);
    }

    /**
     * Scope a query to only include maintenance with a specific meter reading range.
     */
    public function scopeWithMeterReadingRange($query, $min, $max)
    {
        return $query->whereBetween('meter_reading', [$min, $max]);
    }

    /**
     * Scope a query to only include maintenance with a next maintenance date.
     */
    public function scopeWithNextMaintenanceDate($query)
    {
        return $query->whereNotNull('next_maintenance_date');
    }

    /**
     * Scope a query to only include maintenance with an overdue next maintenance date.
     */
    public function scopeOverdueNextMaintenance($query)
    {
        return $query->where('next_maintenance_date', '<', now());
    }

    /**
     * Scope a query to only include maintenance with a next maintenance date due soon (within 7 days).
     */
    public function scopeNextMaintenanceDueSoon($query)
    {
        return $query->whereBetween('next_maintenance_date', [now(), now()->addDays(7)]);
    }
}
