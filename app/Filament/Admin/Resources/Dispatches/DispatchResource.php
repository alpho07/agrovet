<?php

namespace App\Filament\Admin\Resources\Dispatches;

use App\Filament\Admin\Resources\Dispatches\Pages\{ListDispatches, CreateDispatch, ViewDispatch};
use App\Filament\Admin\Resources\Dispatches\Schemas\{DispatchForm, DispatchInfolist};
use App\Filament\Admin\Resources\Dispatches\Tables\DispatchesTable;
use App\Models\Dispatch;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class DispatchResource extends Resource
{
    protected static ?string $model = Dispatch::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Truck;

    protected static string|UnitEnum|null $navigationGroup = 'Sales & Distribution';

    protected static ?string $navigationLabel = 'Dispatches';

    public static function form(Schema $schema): Schema
    {
        return DispatchForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DispatchInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DispatchesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDispatches::route('/'),
            'create' => CreateDispatch::route('/create'),
            'view'   => ViewDispatch::route('/{record}'),
        ];
    }
}
