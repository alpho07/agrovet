<?php

namespace App\Filament\Admin\Resources\SupplyRequestApprovals\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;

class SupplyRequestApprovalInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([

            TextEntry::make('id')->label('Request #'),

            TextEntry::make('agrovet.name')->label('Agrovet'),

            TextEntry::make('requester.name')->label('Requested By'),

            TextEntry::make('status')->badge(),

            RepeatableEntry::make('items')
                ->label('Requested Items')
                ->schema([
                    TextEntry::make('inventoryItem.name')->label('Item'),
                    TextEntry::make('quantity_requested')->label('Qty'),
                    TextEntry::make('base_price')->label('Base Price')->money('KES', true),
                    TextEntry::make('negotiated_price')->label('Negotiated Price')->money('KES', true),
                    TextEntry::make('line_total')->label('Line Total')->money('KES', true),
                ])
                ->columns(5),

            TextEntry::make('total_amount')
                ->label('Total Request Value')
                ->money('KES', true),

            TextEntry::make('notes')->label('Notes'),

            TextEntry::make('created_at')->dateTime(),
        ]);
    }
}
