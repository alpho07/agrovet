<?php

namespace App\Filament\Admin\Resources\Inventories\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;

class InventoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('item.name')
                    ->label('Item')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('item.sku')
                    ->label('SKU')
                    ->sortable(),

                Tables\Columns\TextColumn::make('item.unit')
                    ->label('Unit'),

                Tables\Columns\TextColumn::make('quantity')
                    ->label('Approved Stock')
                    ->sortable(),

                Tables\Columns\TextColumn::make('item.base_price')
                    ->label('Unit Price'),

                Tables\Columns\TextColumn::make('stock_value')
                    ->label('Stock Value')
                    ->state(fn ($record) => $record->quantity * $record->item->base_price),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime(),
            ])

            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
