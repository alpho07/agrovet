<?php

namespace App\Filament\Admin\Resources\Agrovets\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;

class AgrovetInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextEntry::make('id')->label('ID'),
            TextEntry::make('name')->label('Agrovet Name'),
            TextEntry::make('business_number')->label('Business No.'),
            TextEntry::make('phone')->label('Phone'),
            TextEntry::make('contact_person')->label('Contact Person'),
            TextEntry::make('user.name')->label('Assigned User'),
            TextEntry::make('subCounty.county.name')->label('County'),
            TextEntry::make('subCounty.name')->label('Subcounty'),
            TextEntry::make('location')->label('Location'),
            TextEntry::make('created_at')->date(),
            TextEntry::make('updated_at')->date(),
        ]);
    }
}
