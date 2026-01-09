<?php

namespace App\Filament\Admin\Resources\Receipts\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;

class ReceiptsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('supplyRequest.id')
                    ->label('Request #'),

                Tables\Columns\TextColumn::make('supplyRequest.agrovet.name')
                    ->label('Agrovet'),

                Tables\Columns\TextColumn::make('receiver.name')
                    ->label('Received By'),

                Tables\Columns\TextColumn::make('received_at')
                    ->dateTime(),
            ])

            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
