<?php

namespace App\Filament\Admin\Resources\Payments\Tables;

use Filament\Tables;
use Filament\Tables\Table;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('invoice.invoice_number')
                    ->label('Invoice'),

                Tables\Columns\TextColumn::make('invoice.receipt.supplyRequest.agrovet.name')
                    ->label('Agrovet'),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Amount')
                    ->money('KES', true),

                Tables\Columns\TextColumn::make('method')
                    ->badge(),

                Tables\Columns\TextColumn::make('paid_at')
                    ->dateTime(),
            ])

            ->recordActions([
                \Filament\Actions\ViewAction::make(),
            ]);
    }
}
