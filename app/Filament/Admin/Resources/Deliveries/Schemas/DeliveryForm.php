<?php

namespace App\Filament\Admin\Resources\Deliveries\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

use App\Models\Order;
use App\Models\User;

class DeliveryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                Select::make('order_id')
                    ->label('Order')
                    ->options(Order::pluck('order_number', 'id'))
                    ->required()
                    ->searchable()
                    ->preload(),

                Select::make('delivered_by_id')
                    ->label('Delivered By')
                    ->options(User::pluck('name', 'id'))
                    ->required()
                    ->searchable()
                    ->preload(),

                Select::make('delivery_status')
                    ->label('Delivery Status')
                    ->options([
                        'pending' => 'Pending',
                        'in_transit' => 'In Transit',
                        'delivered' => 'Delivered',
                        'failed' => 'Failed',
                    ])
                    ->default('pending')
                    ->required(),

                DatePicker::make('delivery_date')
                    ->label('Delivery Date')
                    ->required()
                    ->native(false)
                    ->displayFormat('Y-m-d'),

                TextInput::make('vehicle')
                    ->label('Vehicle / Plate No.')
                    ->maxLength(255),

                Textarea::make('notes')
                    ->label('Delivery Notes')
                    ->columnSpan(2),
            ]);
    }
}
