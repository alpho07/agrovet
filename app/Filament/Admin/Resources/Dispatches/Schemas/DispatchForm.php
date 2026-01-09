<?php

namespace App\Filament\Admin\Resources\Dispatches\Schemas;

use App\Models\SupplyRequest;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;

class DispatchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                Select::make('supply_request_id')
                    ->label('Approved Supply Request')
                    ->options(
                        SupplyRequest::query()
                            ->with('agrovet')
                            ->where('status', 'approved')
                            ->whereDoesntHave('dispatch')
                            ->get()
                            ->mapWithKeys(fn ($request) => [
                                $request->id =>
                                    'REQ-'.$request->id
                                    .' | '.$request->agrovet->name
                                    .' | KES '.number_format($request->total_amount, 2),
                            ])
                    )
                    ->searchable()
                    ->required()
                    ->columnSpan(2),

                DateTimePicker::make('dispatched_at')
                    ->label('Dispatched At')
                    ->default(now())
                    ->required(),

                Textarea::make('notes')
                    ->label('Dispatch Notes')
                    ->columnSpan(2),
            ]);
    }
}
