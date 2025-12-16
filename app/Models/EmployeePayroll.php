<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeePayroll extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'employee_id',
        'user_id',
        'payroll_id',
        'start_date',
        'end_date',
        'payment_date',
        'basic_salary',
        'overtime_hours',
        'overtime_rate',
        'overtime_amount',
        'bonus',
        'bonuses',
        'allowances',
        'deductions',
        'tax',
        'tax_amount',
        'tax_deductions',
        'nhif_deductions',
        'nssf_deductions',
        'loan_deductions',
        'other_deductions',
        'hours_worked',
        'net_salary',
        'payment_method',
        'payment_reference',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'payment_date' => 'date',
        'basic_salary' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'overtime_rate' => 'decimal:2',
        'overtime_amount' => 'decimal:2',
        'bonus' => 'decimal:2',
        'allowances' => 'decimal:2',
        'deductions' => 'decimal:2',
        'tax' => 'decimal:2',
        'net_salary' => 'decimal:2',
    ];

    /**
     * Get the employee that owns the payroll record.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user that created the payroll record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the gross salary (basic + overtime + bonus + allowances).
     *
     * @return float
     */
    public function getGrossSalaryAttribute(): float
    {
        return $this->basic_salary + $this->overtime_amount + $this->bonus + $this->allowances;
    }

    /**
     * Get the total deductions (deductions + tax).
     *
     * @return float
     */
    public function getTotalDeductionsAttribute(): float
    {
        return $this->deductions + $this->tax;
    }

    /**
     * Scope a query to only include payrolls with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include payrolls for a specific date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('payment_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include payrolls for a specific payment method.
     */
    public function scopeWithPaymentMethod($query, $method)
    {
        return $query->where('payment_method', $method);
    }

    /**
     * Scope a query to only include payrolls with a payment date in the future.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('payment_date', '>', now())
            ->where('status', '!=', 'cancelled');
    }

    /**
     * Scope a query to only include payrolls with a payment date in the past and status not paid.
     */
    public function scopeOverdue($query)
    {
        return $query->where('payment_date', '<', now())
            ->where('status', 'pending');
    }
}
