<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextEntry::make('name'),
            TextEntry::make('email'),
            TextEntry::make('roles.name')
                ->label('Role')
                ->badge()
                ->separator(', '),
            TextEntry::make('parent.name')->label('Primary Supervisor'),
            TextEntry::make('supervisors.name')->label('Additional Supervisors'),
            TextEntry::make('subordinates.name')->label('Direct Subordinates'),
        ]);
    }
}
