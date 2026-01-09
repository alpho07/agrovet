<?php

namespace App\Filament\Admin\Resources\TempInventoryRequests\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

use App\Models\InventoryItem;
use App\Models\Agrovet;
use App\Models\User;

class TempInventoryRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                Select::make('inventory_item_id')
                    ->label('Inventory Item')
                    ->options(InventoryItem::pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->preload(),

                Select::make('agrovet_id')
                    ->label('Agrovet')
                    ->options(Agrovet::pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->preload(),

                Select::make('user_id')
                    ->label('Requested By')
                    ->options(User::pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->preload(),

                TextInput::make('quantity')
                    ->label('Quantity Requested')
                    ->numeric()
                    ->required(),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->default('pending')
                    ->required(),

                Textarea::make('notes')
                    ->label('Notes / Remarks')
                    ->columnSpan(2),
            ]);
    }
}
