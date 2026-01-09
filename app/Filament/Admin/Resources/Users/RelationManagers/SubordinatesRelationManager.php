<?php

namespace App\Filament\Admin\Resources\Users\RelationManagers;

use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;


class SubordinatesRelationManager extends RelationManager
{
    protected static string $relationship = 'subordinates';

    protected function canManageUser($targetUser): bool
    {
        $current = auth()->user();

        if ($current->hasAnyRole(['Shop Owner (SO)', 'Super Admin (SA)'])) {
            return true;
        }

        if ($current->hasRole('National Sales Manager (NSM)')) {
            return $targetUser->hasAnyRole(['Regional Manager (RM)', 'Technical Manager (TM)', 'Promoter (P)']);
        }

        if ($current->hasRole('Regional Manager (RM)')) {
            return $targetUser->hasAnyRole(['Technical Manager (TM)', 'Promoter (P)']);
        }

        if ($current->hasRole('Technical Manager (TM)')) {
            return $targetUser->hasRole('Promoter (P)');
        }

        return false;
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
                AttachAction::make()
                    ->visible(fn() => $this->canManageUser($this->getOwnerRecord())),
            ])
            ->recordActions([
                DetachAction::make()
                    ->visible(fn($record) =>    !$this->isCircular($record) && $this->canManageUser($record)),
            ]);
    }

    protected function isCircular($targetUser): bool
    {
        return $this->getOwnerRecord()->id === $targetUser->id;
    }
}
