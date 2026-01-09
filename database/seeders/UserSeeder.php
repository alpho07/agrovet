<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Main Shop Owner',
                'email' => 'so@example.com',
                'password' => Hash::make('password'),
                'role' => 'Shop Owner (SO)',
            ],
            [
                'name' => 'System Admin',
                'email' => 'sa@example.com',
                'password' => Hash::make('password'),
                'role' => 'Super Admin (SA)',
            ],
            [
                'name' => 'National Sales Manager',
                'email' => 'nsm@example.com',
                'password' => Hash::make('password'),
                'role' => 'National Sales Manager (NSM)',
            ],
            [
                'name' => 'Regional Manager',
                'email' => 'rm@example.com',
                'password' => Hash::make('password'),
                'role' => 'Regional Manager (RM)',
            ],
            [
                'name' => 'Technical Manager',
                'email' => 'tm@example.com',
                'password' => Hash::make('password'),
                'role' => 'Technical Manager (TM)',
            ],
            [
                'name' => 'Production Manager',
                'email' => 'pm@example.com',
                'password' => Hash::make('password'),
                'role' => 'Production Manager (PM)',
            ],
            [
                'name' => 'Promoter Staff',
                'email' => 'p@example.com',
                'password' => Hash::make('password'),
                'role' => 'Promoter (P)',
            ],
        ];

        foreach ($users as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            $user->assignRole($data['role']);
        }
    }
}
