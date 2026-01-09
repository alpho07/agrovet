<?php

namespace App\Filament\Admin\Resources\InventoryStockRequests\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;

class InventoryStockRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextEntry::make('id')->label('Request ID'),
            TextEntry::make('item.name')->label('Item'),
            TextEntry::make('type')->label('Action'),
            TextEntry::make('requested_quantity')->label('Quantity'),
            TextEntry::make('status')->badge(),
            TextEntry::make('reason')->label('Reason'),
            TextEntry::make('requester.name')->label('Requested By'),
            TextEntry::make('approved_by')->label('Approved By'),
            TextEntry::make('approved_at')->dateTime(),
            TextEntry::make('created_at')->dateTime(),
        ]);
    }
}
