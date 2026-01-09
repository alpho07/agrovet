<?php

namespace App\Filament\Admin\Resources\InventoryStockApprovals\Pages;

use App\Filament\Admin\Resources\InventoryStockApprovals\InventoryStockApprovalResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInventoryStockApproval extends CreateRecord
{
    protected static string $resource = InventoryStockApprovalResource::class;
}
