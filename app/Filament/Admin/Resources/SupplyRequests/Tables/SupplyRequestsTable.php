<?php

namespace App\Filament\Admin\Resources\SupplyRequests\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;

class SupplyRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('id')
                    ->label('Request #')
                    ->sortable(),

                Tables\Columns\TextColumn::make('agrovet.name')
                    ->label('Agrovet')
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge(),

                Tables\Columns\TextColumn::make('items_count')
                    ->label('Items')
                    ->counts('items'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),
            ])

            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn ($record) =>
                        in_array($record->status, ['draft', 'pending_approval'])
                    ),
            ]);
    }
}
