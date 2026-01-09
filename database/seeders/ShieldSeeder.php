<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use BezhanSalleh\FilamentShield\Support\Utils;
use Spatie\Permission\PermissionRegistrar;

class ShieldSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $rolesWithPermissions = '[{"name":"super_admin","guard_name":"web","permissions":["ViewAny:Agrovet","View:Agrovet","Create:Agrovet","Update:Agrovet","Delete:Agrovet","Restore:Agrovet","ForceDelete:Agrovet","ForceDeleteAny:Agrovet","RestoreAny:Agrovet","Replicate:Agrovet","Reorder:Agrovet","ViewAny:County","View:County","Create:County","Update:County","Delete:County","Restore:County","ForceDelete:County","ForceDeleteAny:County","RestoreAny:County","Replicate:County","Reorder:County","ViewAny:Delivery","View:Delivery","Create:Delivery","Update:Delivery","Delete:Delivery","Restore:Delivery","ForceDelete:Delivery","ForceDeleteAny:Delivery","RestoreAny:Delivery","Replicate:Delivery","Reorder:Delivery","ViewAny:InventoryItem","View:InventoryItem","Create:InventoryItem","Update:InventoryItem","Delete:InventoryItem","Restore:InventoryItem","ForceDelete:InventoryItem","ForceDeleteAny:InventoryItem","RestoreAny:InventoryItem","Replicate:InventoryItem","Reorder:InventoryItem","ViewAny:Order","View:Order","Create:Order","Update:Order","Delete:Order","Restore:Order","ForceDelete:Order","ForceDeleteAny:Order","RestoreAny:Order","Replicate:Order","Reorder:Order","ViewAny:Payment","View:Payment","Create:Payment","Update:Payment","Delete:Payment","Restore:Payment","ForceDelete:Payment","ForceDeleteAny:Payment","RestoreAny:Payment","Replicate:Payment","Reorder:Payment","ViewAny:Role","View:Role","Create:Role","Update:Role","Delete:Role","Restore:Role","ForceDelete:Role","ForceDeleteAny:Role","RestoreAny:Role","Replicate:Role","Reorder:Role","ViewAny:SalesTarget","View:SalesTarget","Create:SalesTarget","Update:SalesTarget","Delete:SalesTarget","Restore:SalesTarget","ForceDelete:SalesTarget","ForceDeleteAny:SalesTarget","RestoreAny:SalesTarget","Replicate:SalesTarget","Reorder:SalesTarget","ViewAny:SubCounty","View:SubCounty","Create:SubCounty","Update:SubCounty","Delete:SubCounty","Restore:SubCounty","ForceDelete:SubCounty","ForceDeleteAny:SubCounty","RestoreAny:SubCounty","Replicate:SubCounty","Reorder:SubCounty","ViewAny:TempInventoryRequest","View:TempInventoryRequest","Create:TempInventoryRequest","Update:TempInventoryRequest","Delete:TempInventoryRequest","Restore:TempInventoryRequest","ForceDelete:TempInventoryRequest","ForceDeleteAny:TempInventoryRequest","RestoreAny:TempInventoryRequest","Replicate:TempInventoryRequest","Reorder:TempInventoryRequest","ViewAny:User","View:User","Create:User","Update:User","Delete:User","Restore:User","ForceDelete:User","ForceDeleteAny:User","RestoreAny:User","Replicate:User","Reorder:User"]}]';
        $directPermissions = '[]';

        static::makeRolesWithPermissions($rolesWithPermissions);
        static::makeDirectPermissions($directPermissions);

        $this->command->info('Shield Seeding Completed.');
    }

    protected static function makeRolesWithPermissions(string $rolesWithPermissions): void
    {
        if (! blank($rolePlusPermissions = json_decode($rolesWithPermissions, true))) {
            /** @var Model $roleModel */
            $roleModel = Utils::getRoleModel();
            /** @var Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($rolePlusPermissions as $rolePlusPermission) {
                $role = $roleModel::firstOrCreate([
                    'name' => $rolePlusPermission['name'],
                    'guard_name' => $rolePlusPermission['guard_name'],
                ]);

                if (! blank($rolePlusPermission['permissions'])) {
                    $permissionModels = collect($rolePlusPermission['permissions'])
                        ->map(fn ($permission) => $permissionModel::firstOrCreate([
                            'name' => $permission,
                            'guard_name' => $rolePlusPermission['guard_name'],
                        ]))
                        ->all();

                    $role->syncPermissions($permissionModels);
                }
            }
        }
    }

    public static function makeDirectPermissions(string $directPermissions): void
    {
        if (! blank($permissions = json_decode($directPermissions, true))) {
            /** @var Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($permissions as $permission) {
                if ($permissionModel::whereName($permission)->doesntExist()) {
                    $permissionModel::create([
                        'name' => $permission['name'],
                        'guard_name' => $permission['guard_name'],
                    ]);
                }
            }
        }
    }
}
