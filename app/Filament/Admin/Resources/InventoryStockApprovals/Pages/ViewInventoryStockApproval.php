<?php

namespace App\Filament\Admin\Resources\InventoryStockApprovals\Pages;

use App\Filament\Admin\Resources\InventoryStockApprovals\InventoryStockApprovalResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewInventoryStockApproval extends ViewRecord
{
    protected static string $resource = InventoryStockApprovalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
