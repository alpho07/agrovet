<?php

namespace App\Filament\Admin\Resources\SalesTargets\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\MonthPicker;
use Filament\Forms\Components\Textarea;

use App\Models\Agrovet;
use Filament\Forms\Components\DatePicker;

class SalesTargetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                Select::make('agrovet_id')
                    ->label('Agrovet')
                    ->options(Agrovet::pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->preload(),

                DatePicker::make('target_month')
                    ->label('Target Month')
                    ->required(),

                TextInput::make('target_amount')
                    ->label('Target Amount')
                    ->numeric()
                    ->required(),

                TextInput::make('achieved_amount')
                    ->label('Achieved Amount')
                    ->numeric()
                    ->default(0)
                    ->required(),

                Textarea::make('notes')
                    ->label('Notes')
                    ->columnSpan(2),
            ]);
    }
}
