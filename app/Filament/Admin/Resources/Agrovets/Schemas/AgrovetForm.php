<?php

namespace App\Filament\Admin\Resources\Agrovets\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use App\Models\User;
use App\Models\SubCounty;

class AgrovetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                TextInput::make('name')
                    ->label('Agrovet Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('business_number')
                    ->label('Business Registration No.')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                TextInput::make('phone')
                    ->label('Phone Number')
                    ->tel()
                    ->required()
                    ->maxLength(20),

                TextInput::make('contact_person')
                    ->label('Contact Person')
                    ->maxLength(255),

                Select::make('user_id')
                    ->label('Assigned User (Owner / Manager)')
                    ->options(User::pluck('name', 'id'))
                    ->required()
                    ->searchable()
                    ->preload(),

                Select::make('sub_county_id')
                    ->label('Subcounty')
                    ->options(SubCounty::pluck('name', 'id'))
                    ->required()
                    ->searchable()
                    ->preload(),

                TextInput::make('location')
                    ->label('Physical Location')
                    ->maxLength(255),
            ]);
    }
}
