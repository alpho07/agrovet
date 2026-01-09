<?php

namespace App\Filament\Admin\Resources\InventoryItems\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;

class InventoryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                TextInput::make('name')
                    ->label('Item Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('sku')
                    ->label('SKU')
                    ->placeholder('INV-001')
                    ->unique(ignoreRecord: true)
                    ->required()
                    ->maxLength(255),

                TextInput::make('unit')
                    ->label('Unit of Measure')
                    ->placeholder('KG, Litre, Piece')
                    ->required()
                    ->maxLength(50),

                TextInput::make('base_price')
                    ->label('Base Price')
                    ->numeric()
                    ->required(),

                Textarea::make('description')
                    ->label('Description')
                    ->columnSpan(2),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->columnSpan(2),

                /**
                 * PM-only temporary stock input
                 * NOT persisted on inventory_items
                 */
                TextInput::make('initial_quantity')
                    ->label('Initial Stock (Pending Approval)')
                    ->numeric()
                    ->visible(fn () => auth()->user()?->hasRole('Production Manager (PM)'))
                    ->dehydrated(false)
                    ->columnSpan(2),
            ]);
    }
}
