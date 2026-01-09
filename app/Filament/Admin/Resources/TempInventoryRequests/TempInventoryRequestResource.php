<?php

namespace App\Filament\Admin\Resources\TempInventoryRequests;

use App\Filament\Admin\Resources\TempInventoryRequests\Pages\CreateTempInventoryRequest;
use App\Filament\Admin\Resources\TempInventoryRequests\Pages\EditTempInventoryRequest;
use App\Filament\Admin\Resources\TempInventoryRequests\Pages\ListTempInventoryRequests;
use App\Filament\Admin\Resources\TempInventoryRequests\Pages\ViewTempInventoryRequest;
use App\Filament\Admin\Resources\TempInventoryRequests\Schemas\TempInventoryRequestForm;
use App\Filament\Admin\Resources\TempInventoryRequests\Schemas\TempInventoryRequestInfolist;
use App\Filament\Admin\Resources\TempInventoryRequests\Tables\TempInventoryRequestsTable;
use App\Models\TempInventoryRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TempInventoryRequestResource extends Resource
{
    protected static ?string $model = TempInventoryRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocumentCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Inventory Management';

    protected static ?string $navigationLabel = 'Inventory Requests';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return TempInventoryRequestForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TempInventoryRequestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TempInventoryRequestsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTempInventoryRequests::route('/'),
            'create' => CreateTempInventoryRequest::route('/create'),
            'view' => ViewTempInventoryRequest::route('/{record}'),
            'edit' => EditTempInventoryRequest::route('/{record}/edit'),
        ];
    }
}
