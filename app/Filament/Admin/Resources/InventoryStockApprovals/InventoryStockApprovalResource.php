<?php

namespace App\Filament\Admin\Resources\InventoryStockApprovals;

use App\Filament\Admin\Resources\InventoryStockApprovals\Pages\ListInventoryStockApprovals;
use App\Filament\Admin\Resources\InventoryStockApprovals\Tables\InventoryStockApprovalsTable;
use App\Models\InventoryStockRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class InventoryStockApprovalResource extends Resource
{
    protected static ?string $model = InventoryStockRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CheckCircle;

    protected static string|UnitEnum|null $navigationGroup = 'Inventory Management';

    protected static ?string $navigationLabel = 'Stock Approvals';

     public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('status', 'pending');
    }

    public static function table(Table $table): Table
    {
        return InventoryStockApprovalsTable::configure($table);
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->hasRole('Shop Owner (SO)');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInventoryStockApprovals::route('/'),
        ];
    }
}
