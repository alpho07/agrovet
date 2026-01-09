<?php

namespace App\Filament\Admin\Resources\Roles\RelationManagers;

use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;


class RolePermissionsRelationManager extends RelationManager
{
    protected static string $relationship = 'permissions';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Permission'),
            ])
            ->headerActions([
                AttachAction::make()
                    ->label('Assign Permission'),
            ])
            ->recordActions([
                DetachAction::make()->label('Remove'),
            ]);
    }
}
