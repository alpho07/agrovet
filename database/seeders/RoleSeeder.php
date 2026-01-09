<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'Shop Owner (SO)',
            'Super Admin (SA)',
            'Production Manager (PM)',
            'National Sales Manager (NSM)',
            'Regional Manager (RM)',
            'Technical Manager (TM)',
            'Promoter (P)',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }
    }
}
