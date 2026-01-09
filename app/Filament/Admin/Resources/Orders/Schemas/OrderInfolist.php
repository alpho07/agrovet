<?php

namespace App\Filament\Admin\Resources\Orders\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([

            TextEntry::make('order_number')->label('Order Number'),
            TextEntry::make('agrovet.name')->label('Agrovet'),
            TextEntry::make('user.name')->label('Placed By'),
            TextEntry::make('status')->label('Status')->badge(),
            TextEntry::make('payment_status')->label('Payment')->badge(),
            TextEntry::make('total_amount')->label('Total'),
            TextEntry::make('notes')->label('Notes'),
            TextEntry::make('created_at')->date(),
            TextEntry::make('updated_at')->date(),

        ]);
    }
}
