<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Lab404\Impersonate\Models\Impersonate;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable
{
    use HasFactory, HasRoles, SoftDeletes, Impersonate, LogsActivity;
    protected static $logName = 'user';

    protected static $logAttributes = ['name', 'email', 'roles'];

    protected static $logOnlyDirty = true;

    protected static $submitEmptyLogs = false;

    public function getDescriptionForEvent(string $eventName): string
    {
        return "User was {$eventName}";
    }

    protected $fillable = [
        'role_id',
        'parent_id',
        'sub_county_id',
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    protected static function booted()
    {
        static::saved(function ($user) {
            if (! $user->roles()->exists()) {
                return;
            }

            // MAIN ROLE (we enforce 1 role per user)
            $roleName = $user->roles->pluck('name')->first();

            // INHERITANCE TREE
            $inheritance = \App\Support\RoleHierarchy::inheritance()[$roleName] ?? [];

            // ALL ROLES IN THE INHERITANCE CHAIN
            $rolesToSync = array_merge([$roleName], $inheritance);

            // GET PERMISSIONS FOR ALL INHERITED ROLES
            $permissions = \Spatie\Permission\Models\Permission::whereHas('roles', function ($q) use ($rolesToSync) {
                $q->whereIn('name', $rolesToSync);
            })->pluck('name')->toArray();

            // APPLY PERMISSIONS TO USER
            $user->syncPermissions($permissions);
        });
    }





    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(User::class, 'parent_id');
    }

    /** PIVOT SUPERVISION **/
    public function supervisors(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'supervisor_user',
            'subordinate_id',
            'supervisor_id'
        )->withTimestamps();
    }

    public function subordinates(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'supervisor_user',
            'supervisor_id',
            'subordinate_id'
        )->withTimestamps();
    }

    public function counties()
    {
        return $this->belongsToMany(County::class, 'user_county');
    }

    public function subCounties()
    {
        return $this->belongsToMany(SubCounty::class, 'user_sub_county');
    }

    /** RECURSIVE SUBORDINATE RETRIEVAL **/
    public function allSubordinatesRecursive()
    {
        return $this->subordinates()->with('allSubordinatesRecursive');
    }

    /** FLAT LIST OF ALL SUBORDINATES **/
    public function subordinateIdsFlattened(): array
    {
        $ids = [];

        foreach ($this->subordinates as $sub) {
            $ids[] = $sub->id;
            $ids = array_merge($ids, $sub->subordinateIdsFlattened());
        }

        return array_unique($ids);
    }

    /** ROLE RELATION **/
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logOnly(['name', 'email'])
        ->useLogName('user')
        ->logOnlyDirty()
        ->dontSubmitEmptyLogs();
}
}
