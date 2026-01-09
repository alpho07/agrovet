<?php

namespace App\Filament\Admin\Resources\Dispatches\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;

class DispatchInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([

            TextEntry::make('supplyRequest.id')
                ->label('Supply Request #'),

            TextEntry::make('supplyRequest.agrovet.name')
                ->label('Agrovet'),

            TextEntry::make('dispatcher.name')
                ->label('Dispatched By'),

            TextEntry::make('dispatched_at')
                ->dateTime(),

            RepeatableEntry::make('supplyRequest.items')
                ->label('Dispatched Items')
                ->schema([
                    TextEntry::make('inventoryItem.name')->label('Item'),
                    TextEntry::make('quantity_requested')->label('Qty'),
                    TextEntry::make('negotiated_price')->label('Unit Price')->money('KES', true),
                    TextEntry::make('line_total')->label('Line Total')->money('KES', true),
                ])
                ->columns(4),

            TextEntry::make('supplyRequest.total_amount')
                ->label('Total Dispatch Value')
                ->money('KES', true),

            TextEntry::make('notes'),
        ]);
    }
}
