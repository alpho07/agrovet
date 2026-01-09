<?php

namespace App\Filament\Admin\Resources\SupplyRequestApprovals;

use App\Filament\Admin\Resources\SupplyRequestApprovals\Pages\ListSupplyRequestApprovals;
use App\Filament\Admin\Resources\SupplyRequestApprovals\Pages\ReviewSupplyRequest;
use App\Filament\Admin\Resources\SupplyRequestApprovals\Schemas\SupplyRequestApprovalInfolist;
use App\Filament\Admin\Resources\SupplyRequestApprovals\Tables\SupplyRequestApprovalsTable;
use App\Models\SupplyRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder;

class SupplyRequestApprovalResource extends Resource
{
    protected static ?string $model = SupplyRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CheckBadge;

    protected static string|UnitEnum|null $navigationGroup = 'Sales & Distribution';

    protected static ?string $navigationLabel = 'Supply Approvals';

    protected static ?string $recordTitleAttribute = 'id';

    /**
     * 🔒 NSM ONLY
     */
    public static function shouldRegisterNavigation(): bool
    {
        return true;
       // return auth()->user()?->hasRole('National Sales Manager (NSM)');
    }

    /**
     * ✅ Only pending approvals appear here
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['agrovet', 'items.inventoryItem', 'requester'])
            ->where('status', 'pending_approval');
    }

    public static function table(Table $table): Table
    {
        return SupplyRequestApprovalsTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SupplyRequestApprovalInfolist::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSupplyRequestApprovals::route('/'),
            'review' => ReviewSupplyRequest::route('/{record}/review'),
        ];
    }
}
