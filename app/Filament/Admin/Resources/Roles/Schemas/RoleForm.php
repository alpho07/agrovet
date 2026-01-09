<?php

namespace App\Filament\Admin\Resources\Roles\Schemas;

use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section as ComponentsSection;
use Filament\Schemas\Schema;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            ComponentsSection::make('Role Details')
                ->schema([
                    TextInput::make('name')
                        ->label('Role Name')
                        ->required(),

                    TextInput::make('guard_name')
                        ->default('web')
                        ->required(),
                ]),

            ComponentsSection::make('Assign Permissions')
                ->schema([
                    Select::make('permissions')
                        ->multiple()
                        ->relationship('permissions', 'name')
                        ->preload()
                        ->searchable()
                        ->columnSpanFull(),
                ])
                ->collapsed(false),
        ]);
    }
}
