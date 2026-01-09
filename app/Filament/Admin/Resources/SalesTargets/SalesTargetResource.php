<?php

namespace App\Filament\Admin\Resources\SalesTargets;

use App\Filament\Admin\Resources\SalesTargets\Pages\CreateSalesTarget;
use App\Filament\Admin\Resources\SalesTargets\Pages\EditSalesTarget;
use App\Filament\Admin\Resources\SalesTargets\Pages\ListSalesTargets;
use App\Filament\Admin\Resources\SalesTargets\Pages\ViewSalesTarget;
use App\Filament\Admin\Resources\SalesTargets\Schemas\SalesTargetForm;
use App\Filament\Admin\Resources\SalesTargets\Schemas\SalesTargetInfolist;
use App\Filament\Admin\Resources\SalesTargets\Tables\SalesTargetsTable;
use App\Models\SalesTarget;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SalesTargetResource extends Resource
{
    protected static ?string $model = SalesTarget::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ChartBar;
    protected static string|UnitEnum|null $navigationGroup = 'Target Management';
    protected static ?string $navigationLabel = 'Sales Targets';

    protected static ?string $recordTitleAttribute = 'target_month';

    public static function form(Schema $schema): Schema
    {
        return SalesTargetForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SalesTargetInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SalesTargetsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSalesTargets::route('/'),
            'create' => CreateSalesTarget::route('/create'),
            'view' => ViewSalesTarget::route('/{record}'),
            'edit' => EditSalesTarget::route('/{record}/edit'),
        ];
    }
}
