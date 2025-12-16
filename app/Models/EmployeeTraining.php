<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeTraining extends Model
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
        'training_name',
        'description',
        'trainer',
        'location',
        'start_date',
        'end_date',
        'status',
        'cost',
        'certificate_id',
        'certificate_expiry_date',
        'performance',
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
        'certificate_expiry_date' => 'date',
        'cost' => 'decimal:2',
    ];

    /**
     * Get the employee that owns the training record.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user that created the training record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if the certificate is expired.
     *
     * @return bool|null
     */
    public function getIsCertificateExpiredAttribute(): ?bool
    {
        if (!$this->certificate_expiry_date) {
            return null;
        }
        return $this->certificate_expiry_date->isPast();
    }

    /**
     * Check if the certificate is expiring soon (e.g., within 30 days).
     *
     * @return bool|null
     */
    public function getIsCertificateExpiringSoonAttribute(): ?bool
    {
        if (!$this->certificate_expiry_date) {
            return null;
        }
        return $this->certificate_expiry_date->diffInDays(now()) <= 30 && $this->certificate_expiry_date->isFuture();
    }

    /**
     * Get the duration of the training in days.
     *
     * @return int|null
     */
    public function getDurationDaysAttribute(): ?int
    {
        if (!$this->end_date) {
            return null;
        }
        return $this->start_date->diffInDays($this->end_date) + 1; // +1 to include both start and end days
    }

    /**
     * Scope a query to only include trainings with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include trainings with a specific performance rating.
     */
    public function scopeWithPerformance($query, $performance)
    {
        return $query->where('performance', $performance);
    }

    /**
     * Scope a query to only include trainings for a specific date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('start_date', [$startDate, $endDate])
            ->orWhereBetween('end_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include trainings with expired certificates.
     */
    public function scopeWithExpiredCertificates($query)
    {
        return $query->whereNotNull('certificate_expiry_date')
            ->where('certificate_expiry_date', '<', now());
    }

    /**
     * Scope a query to only include trainings with certificates expiring soon.
     */
    public function scopeWithCertificatesExpiringSoon($query, $days = 30)
    {
        return $query->whereNotNull('certificate_expiry_date')
            ->whereBetween('certificate_expiry_date', [now(), now()->addDays($days)]);
    }
}
