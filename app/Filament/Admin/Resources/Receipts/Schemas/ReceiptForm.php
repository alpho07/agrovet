<?php

namespace App\Filament\Admin\Resources\Receipts\Schemas;

use App\Models\SupplyRequest;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;

class ReceiptForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                Select::make('supply_request_id')
                    ->label('Dispatched Supply Request')
                    ->options(
                        SupplyRequest::query()
                            ->with(['agrovet', 'items.inventoryItem'])
                            ->where('status', 'dispatched')
                            ->whereDoesntHave('receipt')
                            ->get()
                            ->mapWithKeys(fn ($req) => [
                                $req->id =>
                                    'REQ-'.$req->id
                                    .' | '.$req->agrovet->name
                                    .' | KES '.number_format($req->total_amount, 2),
                            ])
                    )
                    ->searchable()
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if (! $state) {
                            $set('items', []);
                            return;
                        }

                        $request = SupplyRequest::with('items.inventoryItem')->find($state);

                        $set('items', $request->items->map(fn ($item) => [
                            'inventory_item_id' => $item->inventory_item_id,
                            'item_name' => $item->inventoryItem->name,
                            'quantity_received' => $item->quantity_requested, // default full receipt
                        ])->toArray());
                    })
                    ->columnSpan(2),

                DateTimePicker::make('received_at')
                    ->label('Received At')
                    ->default(now())
                    ->required(),

                Repeater::make('items')
                    ->label('Received Items')
                    ->columnSpan(2)
                    ->schema([

                        Hidden::make('inventory_item_id'),

                        Placeholder::make('item_name')
                            ->label('Item'),

                        TextInput::make('quantity_received')
                            ->label('Qty Received')
                            ->numeric()
                            ->required(),
                    ]),

                Textarea::make('notes')
                    ->columnSpan(2),
            ]);
    }
}
