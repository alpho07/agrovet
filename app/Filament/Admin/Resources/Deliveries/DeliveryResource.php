<?php

namespace App\Filament\Admin\Resources\Deliveries;

use App\Filament\Admin\Resources\Deliveries\Pages\CreateDelivery;
use App\Filament\Admin\Resources\Deliveries\Pages\EditDelivery;
use App\Filament\Admin\Resources\Deliveries\Pages\ListDeliveries;
use App\Filament\Admin\Resources\Deliveries\Pages\ViewDelivery;
use App\Filament\Admin\Resources\Deliveries\Schemas\DeliveryForm;
use App\Filament\Admin\Resources\Deliveries\Schemas\DeliveryInfolist;
use App\Filament\Admin\Resources\Deliveries\Tables\DeliveriesTable;
use App\Models\Delivery;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class DeliveryResource extends Resource
{
    protected static ?string $model = Delivery::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Truck;
    protected static string|UnitEnum|null $navigationGroup = 'Delivery Management';
    protected static ?string $navigationLabel = 'Deliveries';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return DeliveryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DeliveryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DeliveriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDeliveries::route('/'),
            'create' => CreateDelivery::route('/create'),
            'view' => ViewDelivery::route('/{record}'),
            'edit' => EditDelivery::route('/{record}/edit'),
        ];
    }
}
