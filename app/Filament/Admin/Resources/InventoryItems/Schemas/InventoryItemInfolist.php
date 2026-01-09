<?php

namespace App\Filament\Admin\Resources\InventoryItems\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\KeyValueEntry;

class InventoryItemInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextEntry::make('id')->label('ID'),
            TextEntry::make('name')->label('Item Name'),
            TextEntry::make('sku')->label('SKU'),
            TextEntry::make('unit')->label('Unit'),
            TextEntry::make('base_price')->label('Base Price'),
            TextEntry::make('description')->label('Description'),
            TextEntry::make('is_active')->label('Active'),
            TextEntry::make('created_at')->date(),
            TextEntry::make('updated_at')->date(),
        ]);
    }
}
