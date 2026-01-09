<?php

namespace App\Filament\Admin\Resources\Orders\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;

use App\Models\Agrovet;
use App\Models\User;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                TextInput::make('order_number')
                    ->label('Order Number')
                    ->readonly()
                    ->default(fn () => 'ORD-' . time())
                    ->columnSpan(2),

                Select::make('agrovet_id')
                    ->label('Agrovet')
                    ->options(Agrovet::pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->preload(),

                Select::make('user_id')
                    ->label('Placed By')
                    ->options(User::pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->preload(),

                Select::make('status')
                    ->label('Order Status')
                    ->options([
                        'draft' => 'Draft',
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'dispatched' => 'Dispatched',
                        'delivered' => 'Delivered',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('draft')
                    ->required(),

                Select::make('payment_status')
                    ->label('Payment Status')
                    ->options([
                        'unpaid' => 'Unpaid',
                        'partial' => 'Partially Paid',
                        'paid' => 'Paid',
                    ])
                    ->default('unpaid')
                    ->required(),

                TextInput::make('total_amount')
                    ->label('Total Amount')
                    ->numeric()
                    ->default(0)
                    ->readonly()
                    ->columnSpan(2),

                Textarea::make('notes')
                    ->label('Notes')
                    ->columnSpan(2),
            ]);
    }
}
