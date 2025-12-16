<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class HelpCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'sort_order',
        'roles',
        'is_active',
    ];

    protected $casts = [
        'roles' => 'array',
        'is_active' => 'boolean',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the articles in this category.
     */
    public function articles(): HasMany
    {
        return $this->hasMany(HelpArticle::class, 'category', 'slug');
    }

    /**
     * Scope to get active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get categories visible to a specific user role.
     */
    public function scopeVisibleToRole($query, $role)
    {
        return $query->where(function ($q) use ($role) {
            $q->whereNull('roles')
              ->orWhereJsonContains('roles', $role);
        });
    }

    /**
     * Scope to order by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Check if user can view this category.
     */
    public function canBeViewedBy(User $user): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if (is_null($this->roles) || empty($this->roles)) {
            return true;
        }

        // Ensure roles is always an array
        $roles = $this->roles;
        if (is_string($roles)) {
            $roles = json_decode($roles, true) ?: [$roles];
        }
        if (!is_array($roles)) {
            $roles = [$roles];
        }

        return in_array($user->role, $roles);
    }

    /**
     * Get the number of published articles in this category for a specific role.
     */
    public function getArticleCountForRole(string $role): int
    {
        return $this->articles()
                   ->published()
                   ->visibleToRole($role)
                   ->count();
    }
}
