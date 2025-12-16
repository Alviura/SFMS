<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'employee_id',
        'first_name',
        'last_name',
        'job_title',
        'department',
        'employment_type',
        'phone',
        'email',
        'address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'national_id',
        'date_of_birth',
        'date_of_joining',
        'contract_end_date',
        'salary',
        'salary_type',
        'payment_schedule',
        'is_active',
        'notes',
        'bank_name',
        'bank_account',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_of_birth' => 'date',
        'date_of_joining' => 'date',
        'contract_end_date' => 'date',
        'salary' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get the employee's full name.
     *
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get the employee's age.
     *
     * @return int|null
     */
    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth ? $this->date_of_birth->diffInYears(now()) : null;
    }

    /**
     * Get the employee's tenure (years of service).
     *
     * @return int
     */
    public function getTenureAttribute(): int
    {
        return $this->date_of_joining->diffInYears(now());
    }

    /**
     * Check if the employee's contract is expiring soon (e.g., within 30 days).
     *
     * @return bool
     */
    public function getContractExpiringSoonAttribute(): bool
    {
        if (!$this->contract_end_date) {
            return false;
        }
        return $this->contract_end_date->diffInDays(now()) <= 30 && $this->contract_end_date->isFuture();
    }

    /**
     * Get the user who created this employee record.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the attendance records for this employee.
     */
    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(EmployeeAttendance::class);
    }

    /**
     * Alias for attendanceRecords relationship.
     */
    public function attendances(): HasMany
    {
        return $this->attendanceRecords();
    }

    /**
     * Get the task assignments for this employee.
     */
    public function taskAssignments(): HasMany
    {
        return $this->hasMany(EmployeeTask::class);
    }

    /**
     * Alias for taskAssignments relationship.
     */
    public function tasks(): HasMany
    {
        return $this->taskAssignments();
    }

    /**
     * Get the payroll records for this employee.
     */
    public function payrollRecords(): HasMany
    {
        return $this->hasMany(EmployeePayroll::class);
    }

    /**
     * Alias for payrollRecords relationship.
     */
    public function payrolls(): HasMany
    {
        return $this->payrollRecords();
    }

    /**
     * Get the training records for this employee.
     */
    public function trainingRecords(): HasMany
    {
        return $this->hasMany(EmployeeTraining::class);
    }

    /**
     * Scope a query to only include active employees.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive employees.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope a query to only include employees with a specific job title.
     */
    public function scopeWithJobTitle($query, $jobTitle)
    {
        return $query->where('job_title', $jobTitle);
    }

    /**
     * Scope a query to only include employees with a specific employment type.
     */
    public function scopeWithEmploymentType($query, $employmentType)
    {
        return $query->where('employment_type', $employmentType);
    }

    /**
     * Scope a query to only include employees with contracts expiring soon.
     */
    public function scopeWithContractExpiringSoon($query, $days = 30)
    {
        return $query->whereNotNull('contract_end_date')
            ->whereBetween('contract_end_date', [now(), now()->addDays($days)]);
    }
}
