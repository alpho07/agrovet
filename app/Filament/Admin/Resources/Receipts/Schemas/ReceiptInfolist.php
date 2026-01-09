<?php

namespace App\Filament\Admin\Resources\Receipts\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;

class ReceiptInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([

            // ---- Receipt Header ----
            TextEntry::make('id')
                ->label('Receipt #'),

            TextEntry::make('supplyRequest.id')
                ->label('Supply Request #'),

            TextEntry::make('supplyRequest.agrovet.name')
                ->label('Agrovet'),

            TextEntry::make('receiver.name')
                ->label('Received By'),

            TextEntry::make('received_at')
                ->label('Received At')
                ->dateTime(),

            // ---- Received Items (THIS IS THE KEY FIX) ----
            RepeatableEntry::make('items')
                ->label('Received Items')
                ->schema([

                    TextEntry::make('inventoryItem.name')
                        ->label('Item'),

                    TextEntry::make('quantity_received')
                        ->label('Quantity Received'),
                ])
                ->columns(2),

            TextEntry::make('notes')
                ->label('Notes')
                ->columnSpanFull(),
        ]);
    }
}
