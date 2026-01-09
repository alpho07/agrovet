<?php

namespace App\Filament\Admin\Resources\Users\RelationManagers;

use App\Support\RoleHierarchy;
use Filament\Actions\AttachAction as ActionsAttachAction;
use Filament\Actions\DetachAction as ActionsDetachAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\AttachAction;
use Filament\Tables\Actions\DetachAction;

class SupervisorsRelationManager extends RelationManager
{
    protected static string $relationship = 'supervisors';

    protected function canManageUser($targetUser): bool
    {
        $current = auth()->user();
        $role = $targetUser->roles->pluck('name')->first();

        return match (true) {
            $current->hasAnyRole([RoleHierarchy::SO, RoleHierarchy::SA]) => true,

            $current->hasRole(RoleHierarchy::NSM) =>
            in_array($role, [RoleHierarchy::RM, RoleHierarchy::TM, RoleHierarchy::P]),

            $current->hasRole(RoleHierarchy::RM) =>
            in_array($role, [RoleHierarchy::TM, RoleHierarchy::P]),

            $current->hasRole(RoleHierarchy::TM) =>
            $role === RoleHierarchy::P,

            default => false
        };
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('email'),
                Tables\Columns\TextColumn::make('roles.name')
                    ->badge()
                    ->separator(', '),
            ])
            ->headerActions([
                ActionsAttachAction::make()
                    ->visible(
                        fn() =>
                        $this->canManageUser($this->getOwnerRecord())
                    ),
            ])
            ->recordActions([
                ActionsDetachAction::make()
                    ->visible(
                        fn($record) =>
                        !$this->isCircular($record) &&
                            $this->canManageUser($record)
                    ),
            ]);
    }

    protected function isCircular($targetUser): bool
    {
        return $this->getOwnerRecord()->id === $targetUser->id;
    }
}
