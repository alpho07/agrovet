<?php

namespace App\Filament\Admin\Resources\SubCounties\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SubCountyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('county_id')
                    ->relationship('county', 'name')
                    ->required(),
                TextInput::make('name')
                    ->required(),
            ]);
    }
}
