<?php

namespace App\Filament\Admin\Resources\SalesTargets\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;

class SalesTargetInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([

            TextEntry::make('agrovet.name')->label('Agrovet'),

            TextEntry::make('target_month')->label('Month'),

            TextEntry::make('target_amount')->label('Target'),

            TextEntry::make('achieved_amount')->label('Achieved'),

            TextEntry::make('notes')->label('Notes'),

            TextEntry::make('created_at')->date(),
            TextEntry::make('updated_at')->date(),
        ]);
    }
}
