<?php

namespace App\Filament\Admin\Resources\Deliveries\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ForceDeleteBulkAction;

class DeliveriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('order.order_number')
                    ->label('Order')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('deliveredBy.name')
                    ->label('Delivered By'),

                Tables\Columns\TextColumn::make('delivery_status')
                    ->label('Status')
                    ->badge(),

                Tables\Columns\TextColumn::make('delivery_date')
                    ->label('Date'),

                Tables\Columns\TextColumn::make('vehicle')
                    ->label('Vehicle'),

                Tables\Columns\TextColumn::make('created_at')->date(),
            ])

            ->filters([
                TrashedFilter::make(),
            ])

            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }
}
