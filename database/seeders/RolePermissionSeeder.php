<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $allPermissions = Permission::all();

        // FULL ACCESS ROLES
        $fullAccess = [
            'Shop Owner (SO)',
            'Super Admin (SA)',
        ];

        foreach ($fullAccess as $roleName) {
            $role = Role::where('name', $roleName)->first();
            $role?->syncPermissions($allPermissions);
        }

        // PRODUCTION MANAGER (PM)
        Role::where('name', 'Production Manager (PM)')
            ->first()
            ?->syncPermissions([
                'inventory.view',
                'temp_inventory.create',
                'temp_inventory.view',
            ]);

        // NSM — All except User admin
        $nsmPermissions = Permission::whereNotIn('name', [
            'users.view', 'users.create', 'users.update', 'users.delete'
        ])->get();

        Role::where('name', 'National Sales Manager (NSM)')
            ->first()
            ?->syncPermissions($nsmPermissions);

        // RM & TM
        $rm_tm = [
            'agrovets.view', 'agrovets.create', 'agrovets.update',
            'orders.view', 'orders.create', 'orders.update',
            'tasks.view', 'tasks.create', 'tasks.update',
            'deliveries.view',
            'payments.view',
            'users.view',
            'users.update',
        ];

        $rm_tm_permissions = Permission::where(function($q) use ($rm_tm) {
            foreach ($rm_tm as $perm) {
                $q->orWhere('name', $perm);
            }
        })->get();

        foreach (['Regional Manager (RM)', 'Technical Manager (TM)'] as $roleName) {
            Role::where('name', $roleName)
                ->first()
                ?->syncPermissions($rm_tm_permissions);
        }

        // PROMOTER (P)
        $promoterPermissions = Permission::whereIn('name', [
            'agrovets.view',
            'orders.view', 'orders.create',
            'tasks.view', 'tasks.create', 'tasks.update',
        ])->get();

        Role::where('name', 'Promoter (P)')
            ->first()
            ?->syncPermissions($promoterPermissions);
    }
}
