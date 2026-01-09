<?php

namespace App\Filament\Admin\Resources\InventoryStockRequests;

use App\Filament\Admin\Resources\InventoryStockRequests\Pages\CreateInventoryStockRequest;
use App\Filament\Admin\Resources\InventoryStockRequests\Pages\EditInventoryStockRequest;
use App\Filament\Admin\Resources\InventoryStockRequests\Pages\ListInventoryStockRequests;
use App\Filament\Admin\Resources\InventoryStockRequests\Pages\ViewInventoryStockRequest;
use App\Filament\Admin\Resources\InventoryStockRequests\Schemas\InventoryStockRequestForm;
use App\Filament\Admin\Resources\InventoryStockRequests\Schemas\InventoryStockRequestInfolist;
use App\Filament\Admin\Resources\InventoryStockRequests\Tables\InventoryStockRequestsTable;
use App\Models\InventoryStockRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class InventoryStockRequestResource extends Resource
{
    protected static ?string $model = InventoryStockRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ArrowsRightLeft;

    protected static string|UnitEnum|null $navigationGroup = 'Inventory Management';

    protected static ?string $navigationLabel = 'Stock Requests';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return InventoryStockRequestForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InventoryStockRequestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InventoryStockRequestsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInventoryStockRequests::route('/'),
            'create' => CreateInventoryStockRequest::route('/create'),
            'view' => ViewInventoryStockRequest::route('/{record}'),
            'edit' => EditInventoryStockRequest::route('/{record}/edit'),
        ];
    }
}
