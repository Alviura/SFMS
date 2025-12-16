<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'phone',
        'address',
        'profile_picture',
        'avatar',
        'is_active',
        'approval_status',
        'is_main_admin',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'approved_at' => 'datetime',
        'is_active' => 'boolean',
        'is_main_admin' => 'boolean',
    ];
    
    /**
     * Check if user has a specific role
     *
     * @param string $role
     * @return bool
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }
    
    /**
     * Check if user has any of the specified roles
     *
     * @param array $roles
     * @return bool
     */
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles);
    }
    
    /**
     * Relationship to user who approved this user
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    
    /**
     * Relationship to users this user has approved
     */
    public function approvedUsers()
    {
        return $this->hasMany(User::class, 'approved_by');
    }

    /**
     * Check if user has admin role
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }
    
    /**
     * Check if user is main admin
     *
     * @return bool
     */
    public function isMainAdmin(): bool
    {
        return $this->is_main_admin === true;
    }
    
    /**
     * Check if user is approved
     *
     * @return bool
     */
    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }
    
    /**
     * Check if user is pending approval
     *
     * @return bool
     */
    public function isPending(): bool
    {
        return $this->approval_status === 'pending';
    }
    
    /**
     * Check if user is rejected
     *
     * @return bool
     */
    public function isRejected(): bool
    {
        return $this->approval_status === 'rejected';
    }
    
    /**
     * Check if user can approve other users
     *
     * @return bool
     */
    public function canApproveUsers(): bool
    {
        return $this->isMainAdmin() && $this->isApproved();
    }
    
    /**
     * Check if user can access full system (approved and active)
     *
     * @return bool
     */
    public function canAccessFullSystem(): bool
    {
        return $this->isApproved() && $this->is_active;
    }
    
    /**
     * Approve this user
     *
     * @param User $approver
     * @return bool
     */
    public function approve(User $approver): bool
    {
        if (!$approver->canApproveUsers()) {
            return false;
        }
        
        $this->approval_status = 'approved';
        $this->approved_by = $approver->id;
        $this->approved_at = now();
        $this->rejection_reason = null;
        
        return $this->save();
    }
    
    /**
     * Reject this user
     *
     * @param User $approver
     * @param string $reason
     * @return bool
     */
    public function reject(User $approver, string $reason = null): bool
    {
        if (!$approver->canApproveUsers()) {
            return false;
        }
        
        $this->approval_status = 'rejected';
        $this->approved_by = $approver->id;
        $this->approved_at = now();
        $this->rejection_reason = $reason;
        
        return $this->save();
    }
    
    /**
     * Check if user has farm manager role
     *
     * @return bool
     */
    public function isFarmManager(): bool
    {
        return $this->hasRole('farm_manager');
    }
    
    /**
     * Check if user has veterinarian role
     *
     * @return bool
     */
    public function isVeterinarian(): bool
    {
        return $this->hasRole('veterinarian');
    }
    
    /**
     * Check if user has milker role
     *
     * @return bool
     */
    public function isMilker(): bool
    {
        return $this->hasRole('milker');
    }
    
    /**
     * Check if user has accountant role
     *
     * @return bool
     */
    public function isAccountant(): bool
    {
        return $this->hasRole('accountant');
    }
    
    /**
     * Check if user can access livestock management
     *
     * @return bool
     */
    public function canAccessLivestock(): bool
    {
        return $this->hasAnyRole(['admin', 'farm_manager', 'veterinarian', 'milker']);
    }
    
    /**
     * Check if user can access milk management
     *
     * @return bool
     */
    public function canAccessMilk(): bool
    {
        return $this->hasAnyRole(['admin', 'farm_manager', 'milker']);
    }
    
    /**
     * Check if user can access feed management
     *
     * @return bool
     */
    public function canAccessFeed(): bool
    {
        return $this->hasAnyRole(['admin', 'farm_manager', 'veterinarian']);
    }
    
    /**
     * Check if user can access human resources
     *
     * @return bool
     */
    public function canAccessHR(): bool
    {
        return $this->hasAnyRole(['admin', 'farm_manager', 'accountant']);
    }
    
    /**
     * Check if user can access agricultural operations
     *
     * @return bool
     */
    public function canAccessAgriculture(): bool
    {
        return $this->hasAnyRole(['admin', 'farm_manager']);
    }
    
    /**
     * Check if user can access fleet management
     *
     * @return bool
     */
    public function canAccessFleet(): bool
    {
        return $this->hasAnyRole(['admin', 'farm_manager']);
    }
    
    /**
     * Check if user can access financial management
     *
     * @return bool
     */
    public function canAccessFinance(): bool
    {
        return $this->hasAnyRole(['admin', 'accountant']);
    }
    
    /**
     * Check if user can access insurance management
     *
     * @return bool
     */
    public function canAccessInsurance(): bool
    {
        return $this->hasAnyRole(['admin', 'farm_manager', 'accountant']);
    }
    
    /**
     * Check if user can access health records (full access)
     *
     * @return bool
     */
    public function canAccessHealthRecords(): bool
    {
        return $this->hasAnyRole(['admin', 'farm_manager', 'veterinarian']);
    }
    
    /**
     * Check if user can access payroll
     *
     * @return bool
     */
    public function canAccessPayroll(): bool
    {
        return $this->hasAnyRole(['admin', 'accountant']);
    }
    
    /**
     * Get role display name
     *
     * @return string
     */
    public function getRoleDisplayName(): string
    {
        return match($this->role) {
            'admin' => 'Administrator',
            'farm_manager' => 'Farm Manager',
            'veterinarian' => 'Veterinarian',
            'milker' => 'Milk Technician',
            'accountant' => 'Accountant',
            default => 'User'
        };
    }
    
    /**
     * Get role color for badges
     *
     * @return string
     */
    public function getRoleColor(): string
    {
        return match($this->role) {
            'admin' => 'danger',
            'farm_manager' => 'success',
            'veterinarian' => 'info',
            'milker' => 'primary',
            'accountant' => 'warning',
            default => 'secondary'
        };
    }
    
    /**
     * Get role priority for hierarchy
     *
     * @return int
     */
    public function getRolePriority(): int
    {
        return match($this->role) {
            'admin' => 10,
            'farm_manager' => 8,
            'accountant' => 6,
            'veterinarian' => 4,
            'milker' => 2,
            default => 1
        };
    }
    
    /**
     * Get the URL to the user's profile photo.
     *
     * @return string
     */
    public function adminlte_image()
    {
        if ($this->avatar) {
            return asset('storage/avatars/' . $this->avatar);
        }
        return asset('images/default-avatar.png');
    }
    
    /**
     * Get the URL to the user's profile page.
     *
     * @return string
     */
    public function adminlte_profile_url()
    {
        return route('profile.index');
    }
    
    /**
     * Get the user's role description.
     *
     * @return string
     */
    public function adminlte_desc()
    {
        return ucfirst($this->role);
    }
}
