<?php

namespace App\Filament\Admin\Resources\Inventories;

use App\Filament\Admin\Resources\Inventories\Pages\ListInventories;
use App\Filament\Admin\Resources\Inventories\Schemas\InventoryInfolist;
use App\Filament\Admin\Resources\Inventories\Tables\InventoriesTable;
use App\Models\InventoryStock;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder;

class InventoryResource extends Resource
{
    protected static ?string $model = InventoryStock::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ArchiveBox;

    protected static string|UnitEnum|null $navigationGroup = 'Inventory Management';

    protected static ?string $navigationLabel = 'Inventory';

    protected static ?string $recordTitleAttribute = 'inventory_item_id';

    /**
     * ✅ Only approved stock exists here by design
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('item')
            ->whereHas('item', fn ($q) => $q->where('is_active', true));
    }

    public static function table(Table $table): Table
    {
        return InventoriesTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InventoryInfolist::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInventories::route('/'),
        ];
    }
}
