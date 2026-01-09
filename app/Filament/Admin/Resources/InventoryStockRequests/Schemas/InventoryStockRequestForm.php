<?php

namespace App\Filament\Admin\Resources\InventoryStockRequests\Schemas;

use App\Models\InventoryItem;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class InventoryStockRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                Select::make('inventory_item_id')
                    ->label('Inventory Item')
                    ->options(
                        InventoryItem::query()
                            ->where('is_active', true)
                            ->pluck('name', 'id')
                    )
                    ->searchable()
                    ->required(),

                Select::make('type')
                    ->label('Stock Action')
                    ->options([
                        'increase' => 'Add Stock',
                        'decrease' => 'Reduce Stock',
                        'adjustment' => 'Set Stock',
                    ])
                    ->required(),

                TextInput::make('requested_quantity')
                    ->label('Quantity')
                    ->numeric()
                    ->required(),

                Textarea::make('reason')
                    ->label('Reason / Notes')
                    ->columnSpan(2),
            ]);
    }
}
