<?php

namespace App\Filament\Admin\Resources\Counties\RelationManagers;

use App\Filament\Admin\Resources\SubCounties\SubCountyResource;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class SubCountyRelationManager extends RelationManager
{
    protected static string $relationship = 'subCounties';

    protected static ?string $relatedResource = SubCountyResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Subcounty')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->date()
                    ->label('Created'),
            ])

            ->headerActions([
                CreateAction::make(),
            ])

            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
