<?php

namespace App\Filament\Admin\Resources\Payments\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;

class PaymentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([

            TextEntry::make('invoice.invoice_number')
                ->label('Invoice'),

            TextEntry::make('invoice.receipt.supplyRequest.agrovet.name')
                ->label('Agrovet'),

            TextEntry::make('amount')
                ->money('KES', true),

            TextEntry::make('method'),

            TextEntry::make('paid_at')
                ->dateTime(),

            TextEntry::make('reference')
                ->label('Reference'),
        ]);
    }
}
