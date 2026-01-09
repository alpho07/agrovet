<?php

namespace App\Filament\Admin\Resources\Dispatches\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;

class DispatchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('supplyRequest.id')
                    ->label('Request #')
                    ->sortable(),

                Tables\Columns\TextColumn::make('supplyRequest.agrovet.name')
                    ->label('Agrovet'),

                Tables\Columns\TextColumn::make('dispatcher.name')
                    ->label('Dispatched By'),

                Tables\Columns\TextColumn::make('dispatched_at')
                    ->dateTime(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),
            ])

            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
