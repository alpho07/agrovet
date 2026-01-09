<?php

namespace App\Filament\Admin\Resources\SupplyRequestApprovals\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use App\Filament\Admin\Resources\SupplyRequestApprovals\SupplyRequestApprovalResource;
use Filament\Actions\Action;

class SupplyRequestApprovalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('id')
                    ->label('Request #')
                    ->sortable(),

                Tables\Columns\TextColumn::make('agrovet.name')
                    ->label('Agrovet')
                    ->searchable(),

                Tables\Columns\TextColumn::make('requester.name')
                    ->label('Requested By'),

                Tables\Columns\TextColumn::make('items_count')
                    ->label('Items')
                    ->counts('items'),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total Value')
                    ->money('KES', true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Requested On')
                    ->dateTime(),
            ])

            ->recordActions([
                Action::make('review')
                    ->label('Review')
                    ->icon('heroicon-o-eye')
                    ->url(fn ($record) =>
                        SupplyRequestApprovalResource::getUrl('review', ['record' => $record])
                    ),
            ]);
    }
}
