<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends SpatieRole
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'guard_name',
        'parent_id',
    ];

    protected static function booted()
    {
        static::saved(function ($role) {
            // refresh permissions for all users with this role
            foreach ($role->users as $user) {
                $user->save(); // triggers the inherited permission sync in User::booted
            }
        });
    }

    /**
     * Custom relationship: Users assigned via role_id column.
     * (Keep separate from Spatie's built-in users() method)
     */
    public function systemUsers(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }

    /**
     * Parent role in the hierarchy.
     */
    public function parent()
    {
        return $this->belongsTo(Role::class, 'parent_id');
    }

    /**
     * Child roles in the hierarchy.
     */
    public function children()
    {
        return $this->hasMany(Role::class, 'parent_id');
    }
}
