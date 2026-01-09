<?php

namespace App\Filament\Admin\Resources\SupplyRequests\Schemas;

use App\Models\Agrovet;
use App\Models\InventoryItem;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class SupplyRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                Select::make('agrovet_id')
                    ->label('Agrovet')
                    ->options(
                        Agrovet::query()->pluck('name', 'id')
                    )
                    ->searchable()
                    ->required()
                    ->columnSpan(2),

                Repeater::make('items')
                    ->label('Requested Items')
                    ->relationship()
                    ->columnSpan(2)
                    ->schema([

                        Select::make('inventory_item_id')
                            ->label('Item')
                            ->options(
                                InventoryItem::query()
                                    ->where('is_active', true)
                                    ->pluck('name', 'id')
                            )
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $item = InventoryItem::find($state);
                                if ($item) {
                                    $set('base_price', $item->base_price);
                                    $set('negotiated_price', $item->base_price);
                                }
                            }),

                        TextInput::make('quantity_requested')
                            ->label('Quantity')
                            ->numeric()
                            ->required(),

                        TextInput::make('base_price')
                            ->label('Base Price')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(),

                        TextInput::make('negotiated_price')
                            ->label('Negotiated Price')
                            ->numeric()
                            ->required(),

                        TextInput::make('line_total')
                            ->label('Line Total')
                            ->numeric()
                            ->disabled()
                            ->dehydrated()
                            ->afterStateHydrated(function (callable $set, $state, $get) {
                                $set(
                                    'line_total',
                                    ($get('quantity_requested') ?? 0)
                                    * ($get('negotiated_price') ?? 0)
                                );
                            }),
                    ]),

                Textarea::make('notes')
                    ->label('Notes')
                    ->columnSpan(2),
            ]);
    }
}
