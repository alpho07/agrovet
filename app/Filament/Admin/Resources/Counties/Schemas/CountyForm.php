<?php

namespace App\Filament\Admin\Resources\Counties\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class CountyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('name')
                    ->label('County Name')
                    ->placeholder('Enter county name')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
            ]);
    }
}
