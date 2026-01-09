<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModelHasPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // ID of the super admin user
        $superAdminId = 1;

        // The model type used by Spatie for users
        $modelType = 'App\\Models\\User';

        // Fetch all permission IDs
        $permissionIds = DB::table('permissions')->pluck('id')->toArray();

        // Clear previous entries (optional but safe)
        DB::table('model_has_permissions')
            ->where('model_type', $modelType)
            ->where('model_id', $superAdminId)
            ->delete();

        // Insert all permissions for this user
        $rows = [];

        foreach ($permissionIds as $pid) {
            $rows[] = [
                'permission_id' => $pid,
                'model_type'    => $modelType,
                'model_id'      => $superAdminId,
            ];
        }

        DB::table('model_has_permissions')->insert($rows);

        echo "✔ All permissions assigned to user ID {$superAdminId} in model_has_permissions.\n";
    }
}
