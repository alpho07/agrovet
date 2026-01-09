<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use App\Models\User;
use App\Models\County;
use App\Models\SubCounty;
use App\Support\RoleHierarchy;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        $currentUser = auth()->user();

        return $schema
            ->columns(2)
            ->components([

                /*
                |--------------------------------------------------------------------------
                | NAME
                |--------------------------------------------------------------------------
                */
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                /*
                |--------------------------------------------------------------------------
                | EMAIL
                |--------------------------------------------------------------------------
                */
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                /*
                |--------------------------------------------------------------------------
                | PASSWORD (Only required on create)
                |--------------------------------------------------------------------------
                */
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->dehydrated(fn($state) => filled($state))
                    ->required(fn($context) => $context === 'create')
                    ->afterStateHydrated(
                        fn($component, $state) =>
                        $component->state('') // hide hashed pw
                    )
                    ->dehydrateStateUsing(
                        fn($state) =>
                        filled($state) ? Hash::make($state) : null
                    ),

                /*
                |--------------------------------------------------------------------------
                | ROLE SELECTION (Dynamic based on logged-in user's role)
                |--------------------------------------------------------------------------
                */
                Select::make('role_id')
                    ->label('Role')
                    ->options(function () use ($currentUser) {
                        $currentRole = $currentUser->roles->pluck('name')->first();
                        $allowed = RoleHierarchy::assignableBy($currentRole);

                        return Role::whereIn('name', $allowed)->pluck('name', 'id');
                    })
                    ->searchable()
                    ->preload()
                    ->required()
                    ->reactive()
                    ->disabled(function ($record) use ($currentUser) {
                        if (! $record) return false;

                        // Roles that should not be able to change their own or others' roles
                        if ($currentUser->hasAnyRole([
                            RoleHierarchy::TM,
                            RoleHierarchy::PM,
                            RoleHierarchy::P,
                        ])) {
                            return true;
                        }

                        return false;
                    }),

                /*
                |--------------------------------------------------------------------------
                | PRIMARY SUPERVISOR (Dynamic filtering by role)
                |--------------------------------------------------------------------------
                */
                Select::make('parent_id')
                    ->label('Primary Supervisor')
                    ->searchable()
                    ->preload()
                    ->options(function ($get) {

                        $roleId = $get('role_id');
                        if (!$roleId) return [];

                        $roleName = Role::find($roleId)?->name;

                        return User::whereHas('roles', function ($q) use ($roleName) {

                            return match ($roleName) {

                                RoleHierarchy::NSM =>
                                $q->whereIn('name', [
                                    RoleHierarchy::SO,
                                    RoleHierarchy::SA
                                ]),

                                RoleHierarchy::RM =>
                                $q->whereIn('name', [
                                    RoleHierarchy::SO,
                                    RoleHierarchy::SA,
                                    RoleHierarchy::NSM
                                ]),

                                RoleHierarchy::TM =>
                                $q->whereIn('name', [
                                    RoleHierarchy::SO,
                                    RoleHierarchy::SA,
                                    RoleHierarchy::NSM,
                                    RoleHierarchy::RM
                                ]),

                                RoleHierarchy::P =>
                                $q->whereIn('name', [
                                    RoleHierarchy::SO,
                                    RoleHierarchy::SA,
                                    RoleHierarchy::NSM,
                                    RoleHierarchy::RM,
                                    RoleHierarchy::TM
                                ]),

                                default => []
                            };
                        })->pluck('name', 'id');
                    }),

                /*
                |--------------------------------------------------------------------------
                | ADDITIONAL SUPERVISORS (Pivot)
                |--------------------------------------------------------------------------
                */
                Select::make('supervisors')
                    ->label('Additional Supervisors')
                    ->multiple()
                    ->relationship('supervisors', 'name')
                    ->preload()
                    ->searchable(),

                /*
                |--------------------------------------------------------------------------
                | COUNTY ASSIGNMENT (RM/NSM/SA/SO)
                |--------------------------------------------------------------------------
                */
                Select::make('counties')
                    ->label('Assigned Counties')
                    ->multiple()
                    ->relationship('counties', 'name')
                    ->preload()
                    ->searchable()
                    ->visible(function ($get) {
                        $roleId = $get('role_id');
                        if (!$roleId) return false;

                        $role = Role::find($roleId)?->name;

                        return in_array($role, [
                            RoleHierarchy::SO,
                            RoleHierarchy::SA,
                            RoleHierarchy::NSM,
                            RoleHierarchy::RM,
                        ]);
                    })
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set, $get) {
                        // If role is downgraded, clear counties
                        $role = Role::find($get('role_id'))?->name;

                        if (! in_array($role, [
                            RoleHierarchy::SO,
                            RoleHierarchy::SA,
                            RoleHierarchy::NSM,
                            RoleHierarchy::RM,
                        ])) {
                            $set('counties', []);
                        }
                    }),

                /*
                |--------------------------------------------------------------------------
                | SUBCOUNTY ASSIGNMENT (TM/P/RM/NSM/SA/SO)
                |--------------------------------------------------------------------------
                */
                Select::make('subCounties')
                    ->label('Assigned Subcounties')
                    ->multiple()
                    ->relationship('subCounties', 'name')
                    ->preload()
                    ->searchable()
                    ->visible(function ($get) {
                        $roleId = $get('role_id');
                        if (!$roleId) return false;

                        $role = Role::find($roleId)?->name;

                        return in_array($role, [
                            RoleHierarchy::TM,
                            RoleHierarchy::P,
                            RoleHierarchy::RM,
                            RoleHierarchy::NSM,
                            RoleHierarchy::SO,
                            RoleHierarchy::SA,
                        ]);
                    })
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set, $get) {

                        $role = Role::find($get('role_id'))?->name;

                        if (! in_array($role, [
                            RoleHierarchy::TM,
                            RoleHierarchy::P,
                            RoleHierarchy::RM,
                            RoleHierarchy::NSM,
                            RoleHierarchy::SO,
                            RoleHierarchy::SA,
                        ])) {
                            $set('subCounties', []);
                        }
                    }),
                Toggle::make('active')
                    ->label('Active')
                    ->default(true)
                    ->inline(false)
                    ->helperText('Deactivated users cannot log in.')

            ]);
    }
}
