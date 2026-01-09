<?php

namespace App\Filament\Admin\Resources\Deliveries\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;

class DeliveryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([

            TextEntry::make('order.order_number')->label('Order'),
            TextEntry::make('deliveredBy.name')->label('Delivered By'),
            TextEntry::make('delivery_status')->label('Status')->badge(),
            TextEntry::make('delivery_date')->label('Date'),
            TextEntry::make('vehicle')->label('Vehicle'),
            TextEntry::make('notes')->label('Notes'),

            TextEntry::make('created_at')->label('Created')->date(),
            TextEntry::make('updated_at')->label('Updated')->date(),

        ]);
    }
}
