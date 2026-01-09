<?php

namespace App\Filament\Admin\Resources\TempInventoryRequests\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;

class TempInventoryRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([

            TextEntry::make('id')->label('ID'),
            TextEntry::make('inventoryItem.name')->label('Item'),
            TextEntry::make('agrovet.name')->label('Agrovet'),
            TextEntry::make('user.name')->label('Requested By'),
            TextEntry::make('quantity')->label('Quantity'),

            TextEntry::make('status')
                ->badge()
                ->label('Status'),

            TextEntry::make('notes')->label('Notes'),

            TextEntry::make('created_at')->date(),
            TextEntry::make('updated_at')->date(),
        ]);
    }
}
