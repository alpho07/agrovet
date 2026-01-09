<?php

namespace App\Filament\Admin\Resources\SubCounties;

use App\Filament\Admin\Resources\SubCounties\Pages\CreateSubCounty;
use App\Filament\Admin\Resources\SubCounties\Pages\EditSubCounty;
use App\Filament\Admin\Resources\SubCounties\Pages\ListSubCounties;
use App\Filament\Admin\Resources\SubCounties\Pages\ViewSubCounty;
use App\Filament\Admin\Resources\SubCounties\Schemas\SubCountyForm;
use App\Filament\Admin\Resources\SubCounties\Schemas\SubCountyInfolist;
use App\Filament\Admin\Resources\SubCounties\Tables\SubCountiesTable;
use App\Models\SubCounty;
use BackedEnum,UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SubCountyResource extends Resource
{
    protected static ?string $model = SubCounty::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected  static string|UnitEnum|null $navigationGroup = 'Location Management';

    protected static ?string $recordTitleAttribute = 'subCounty';

    public static function form(Schema $schema): Schema
    {
        return SubCountyForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SubCountyInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SubCountiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSubCounties::route('/'),
            'create' => CreateSubCounty::route('/create'),
            'view' => ViewSubCounty::route('/{record}'),
            'edit' => EditSubCounty::route('/{record}/edit'),
        ];
    }
}
