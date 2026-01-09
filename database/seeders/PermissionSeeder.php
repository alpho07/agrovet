<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Inventory
            'inventory.view',
            'inventory.create',
            'inventory.update',
            'inventory.delete',

            // Temp Inventory Requests
            'temp_inventory.view',
            'temp_inventory.create',
            'temp_inventory.update',
            'temp_inventory.approve',

            // Orders
            'orders.view',
            'orders.create',
            'orders.update',
            'orders.delete',

            // Deliveries
            'deliveries.view',
            'deliveries.create',
            'deliveries.update',
            'deliveries.delete',

            // Payments
            'payments.view',
            'payments.create',
            'payments.update',
            'payments.delete',

            // Sales Targets
            'salestargets.view',
            'salestargets.create',
            'salestargets.update',
            'salestargets.delete',

            // Agrovets
            'agrovets.view',
            'agrovets.create',
            'agrovets.update',
            'agrovets.delete',

            // Users
            'users.view',
            'users.create',
            'users.update',
            'users.delete',

            // Tasks
            'tasks.view',
            'tasks.create',
            'tasks.update',
            'tasks.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}
