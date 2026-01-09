<?php

namespace App\Filament\Admin\Resources\Inventories\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;

class InventoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextEntry::make('item.name')->label('Item'),
            TextEntry::make('item.sku')->label('SKU'),
            TextEntry::make('item.unit')->label('Unit'),
            TextEntry::make('quantity')->label('Approved Stock'),
            TextEntry::make('item.base_price')->label('Unit Price'),
            TextEntry::make('updated_at')->dateTime(),
        ]);
    }
}
