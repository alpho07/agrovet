<?php

namespace App\Filament\Admin\Resources\Users;

use App\Filament\Admin\Resources\Users\Pages\CreateUser;
use App\Filament\Admin\Resources\Users\Pages\EditUser;
use App\Filament\Admin\Resources\Users\Pages\ListUsers;
use App\Filament\Admin\Resources\Users\Pages\ViewUser;
use App\Filament\Admin\Resources\Users\RelationManagers\SupervisorsRelationManager;
use App\Filament\Admin\Resources\Users\RelationManagers\SubordinatesRelationManager;
use App\Filament\Admin\Resources\Users\Schemas\UserForm;
use App\Filament\Admin\Resources\Users\Schemas\UserInfolist;
use App\Filament\Admin\Resources\Users\Tables\UsersTable;
use App\Models\User;
use App\Services\HierarchyFilterService;
use App\Support\RoleHierarchy;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUser;
    protected static string|UnitEnum|null $navigationGroup = 'User Management';
    protected static ?string $navigationLabel = 'Users';

    /*
    |--------------------------------------------------------------------------
    | GLOBAL FORM, TABLE, INFOLIST
    |--------------------------------------------------------------------------
    */
    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UserInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    public static function getRelations(): array
    {
        return [
            SupervisorsRelationManager::class,
            SubordinatesRelationManager::class,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | PAGES
    |--------------------------------------------------------------------------
    */
    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'view' => ViewUser::route('/{record}'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | PERMISSIONS (Filament Shield + Custom)
    |--------------------------------------------------------------------------
    */


    /*
    |--------------------------------------------------------------------------
    | ROLE-AWARE EDIT RULES
    |--------------------------------------------------------------------------
    */
    public static function canEdit($record): bool
    {
        $user = auth()->user();

        if (!$user->can('users.update')) {
            return false;
        }

        $targetRole = $record->roles->pluck('name')->first();
        $currentRole = $user->roles->pluck('name')->first();

        return match ($currentRole) {
            // SO & SA → full edit
            RoleHierarchy::SO, RoleHierarchy::SA => true,

            // NSM → can edit RM, TM, P
            RoleHierarchy::NSM =>
            in_array($targetRole, [
                RoleHierarchy::RM,
                RoleHierarchy::TM,
                RoleHierarchy::P
            ]),

            // RM → can edit TM, P
            RoleHierarchy::RM =>
            in_array($targetRole, [
                RoleHierarchy::TM,
                RoleHierarchy::P
            ]),

            // TM → can edit P only
            RoleHierarchy::TM =>
            $targetRole === RoleHierarchy::P,

            // P or PM → no edit
            default => false
        };
    }

    /*
    |--------------------------------------------------------------------------
    | GLOBAL FILTER — Ensure each role sees ONLY allowed users
    |--------------------------------------------------------------------------
    */
    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $service = app(HierarchyFilterService::class);

        $query = parent::getEloquentQuery();

        $filtered = $service->filterForUser($query, 'id');


        return $filtered;
    }
}
