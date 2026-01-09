<?php

namespace App\Filament\Admin\Resources\InventoryStockApprovals\Tables;

use App\Models\InventoryStock;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\Action;
use Illuminate\Support\Facades\DB;

class InventoryStockApprovalsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                Tables\Columns\TextColumn::make('item.name')
                    ->label('Item')
                    ->sortable(),

                Tables\Columns\TextColumn::make('requested_quantity')
                    ->label('Requested Qty'),

                Tables\Columns\TextColumn::make('type')
                    ->badge(),

                Tables\Columns\TextColumn::make('current_stock')
                    ->label('Current Stock')
                    ->state(fn ($record) =>
                        InventoryStock::where('inventory_item_id', $record->inventory_item_id)
                            ->value('quantity') ?? 0
                    ),

                Tables\Columns\TextColumn::make('resulting_stock')
                    ->label('Resulting Stock')
                    ->state(function ($record) {
                        $current = InventoryStock::where('inventory_item_id', $record->inventory_item_id)
                            ->value('quantity') ?? 0;

                        return match ($record->type) {
                            'increase' => $current + $record->requested_quantity,
                            'decrease' => $current - $record->requested_quantity,
                            'adjustment' => $record->requested_quantity,
                        };
                    }),

                Tables\Columns\TextColumn::make('requester.name')
                    ->label('Requested By'),
            ])

            ->actions([
                Action::make('approve')
                    ->label('Approve')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        DB::transaction(function () use ($record) {

                            $stock = InventoryStock::firstOrCreate(
                                ['inventory_item_id' => $record->inventory_item_id],
                                ['quantity' => 0]
                            );

                            match ($record->type) {
                                'increase' => $stock->quantity += $record->requested_quantity,
                                'decrease' => $stock->quantity -= $record->requested_quantity,
                                'adjustment' => $stock->quantity = $record->requested_quantity,
                            };

                            $stock->save();

                            $record->update([
                                'status' => 'approved',
                                'approved_by' => auth()->id(),
                                'approved_at' => now(),
                            ]);
                        });
                    }),

                Action::make('reject')
                    ->label('Reject')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn ($record) =>
                        $record->update([
                            'status' => 'rejected',
                            'approved_by' => auth()->id(),
                            'approved_at' => now(),
                        ])
                    ),
            ]);
    }
}
