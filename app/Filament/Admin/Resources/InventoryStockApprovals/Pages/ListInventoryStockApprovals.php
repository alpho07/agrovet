<?php

namespace App\Filament\Admin\Resources\InventoryStockApprovals\Pages;

use App\Filament\Admin\Resources\InventoryStockApprovals\InventoryStockApprovalResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInventoryStockApprovals extends ListRecords
{
    protected static string $resource = InventoryStockApprovalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
