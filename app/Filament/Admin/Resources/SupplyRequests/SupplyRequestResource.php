<?php

namespace App\Filament\Admin\Resources\SupplyRequests;

use App\Filament\Admin\Resources\SupplyRequests\Pages\CreateSupplyRequest;
use App\Filament\Admin\Resources\SupplyRequests\Pages\EditSupplyRequest;
use App\Filament\Admin\Resources\SupplyRequests\Pages\ListSupplyRequests;
use App\Filament\Admin\Resources\SupplyRequests\Pages\ViewSupplyRequest;
use App\Filament\Admin\Resources\SupplyRequests\Schemas\SupplyRequestForm;
use App\Filament\Admin\Resources\SupplyRequests\Schemas\SupplyRequestInfolist;
use App\Filament\Admin\Resources\SupplyRequests\Tables\SupplyRequestsTable;
use App\Models\SupplyRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SupplyRequestResource extends Resource
{
    protected static ?string $model = SupplyRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Sales & Distribution';

    protected static ?string $navigationLabel = 'Supply Requests';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return SupplyRequestForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SupplyRequestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SupplyRequestsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSupplyRequests::route('/'),
            'create' => CreateSupplyRequest::route('/create'),
            'view' => ViewSupplyRequest::route('/{record}'),
            'edit' => EditSupplyRequest::route('/{record}/edit'),
        ];
    }
}
