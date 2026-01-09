<?php

namespace App\Filament\Admin\Resources\Agrovets;

use App\Filament\Admin\Resources\Agrovets\Pages\CreateAgrovet;
use App\Filament\Admin\Resources\Agrovets\Pages\EditAgrovet;
use App\Filament\Admin\Resources\Agrovets\Pages\ListAgrovets;
use App\Filament\Admin\Resources\Agrovets\Pages\ViewAgrovet;
use App\Filament\Admin\Resources\Agrovets\Schemas\AgrovetForm;
use App\Filament\Admin\Resources\Agrovets\Schemas\AgrovetInfolist;
use App\Filament\Admin\Resources\Agrovets\Tables\AgrovetsTable;
use App\Models\Agrovet;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AgrovetResource extends Resource
{
    protected static ?string $model = Agrovet::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::BuildingStorefront;

    protected static string|UnitEnum|null $navigationGroup = 'Location Management';

    protected static ?string $navigationLabel = 'Agrovets';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AgrovetForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AgrovetInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AgrovetsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAgrovets::route('/'),
            'create' => CreateAgrovet::route('/create'),
            'view' => ViewAgrovet::route('/{record}'),
            'edit' => EditAgrovet::route('/{record}/edit'),
        ];
    }
}
